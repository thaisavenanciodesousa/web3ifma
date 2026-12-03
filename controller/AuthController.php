<?php
/**
 * Login, logout e o "guard" de acesso.
 *
 * Serve para dois fins no seminário:
 *  1) criar a sessão (cookie) que mantém o usuário logado;
 *  2) ser a FALHA CONTROLADA da demonstração: senha errada -> HTTP 401.
 */

require_once __DIR__ . '/../config/Session.php';
require_once __DIR__ . '/../dao/UsuarioSistemaDAO.php';

class AuthController
{
    /**
     * Processa o POST do formulário de login.
     * Em sucesso: 302 (redirect) para a home.
     * Em falha:   401 (não autorizado) e volta ao formulário.
     */
    public function login(): void
    {
        csrfValidar();

        $login = trim($_POST['login'] ?? '');
        $senha = $_POST['senha'] ?? '';

        // 1. Validação básica de campo vazio
        if ($login === '' || $senha === '') {
            $this->falhar('Informe usuário e senha.', 'campos_vazios');
            return;
        }

        // 2. Um erro do banco (MariaDB parado) deve virar 500, não 401.
        try {
            $usuario = (new UsuarioSistemaDAO())->buscarPorLogin($login);
        } catch (PDOException $e) {
            http_response_code(500);
            error_log('Falha ao consultar o banco: ' . $e->getMessage());
            $_SESSION['erro_login'] = 'Erro interno: não foi possível falar com o banco de dados.';
            header('Location: ' . urlBase() . '/view/auth/login.php?erro=500');
            exit;
        }

        // 3. Usuário inexistente ou senha errada -> MESMA mensagem (não entregar
        //    ao atacante a informação de qual dos dois errou).
        //
        //    Detalhe de segurança: mesmo quando o usuário não existe, rodamos
        //    password_verify() com um hash descartável, para o tempo de resposta
        //    não revelar se o login existe (ataque de temporização).
        $hashFalso = '$2y$10$LK5597cU/uAMX7YHFrNxL.HdhhXhdsmR16myh0KBsKWMLponHfEd2';

        if ($usuario === null) {
            password_verify($senha, $hashFalso);
            $this->falhar('Usuário ou senha inválidos.', 'credenciais');
            return;
        }

        if (!$usuario->senhaConfere($senha)) {
            $this->falhar('Usuário ou senha inválidos.', 'credenciais');
            return;
        }

        // 4. Sucesso: renova o ID da sessão (evita session fixation)
        session_regenerate_id(true);

        $_SESSION['usuario'] = [
            'id'    => $usuario->getId(),
            'nome'  => $usuario->getNome(),
            'login' => $usuario->getLogin(),
        ];
        unset($_SESSION['erro_login']);

        $destino = $_SESSION['destino'] ?? (urlBase() . '/index.php');
        unset($_SESSION['destino']);

        header('Location: ' . $destino, true, 302);
        exit;
    }

    public function registrar(): void
    {
        csrfValidar();

        $nome = $_POST['nome'] ?? '';
        $login = $_POST['login'] ?? '';
        $senha = $_POST['senha'] ?? '';
        $confirmacao = $_POST['confirmacao_senha'] ?? '';

        if (!is_string($nome) || !is_string($login) || !is_string($senha) || !is_string($confirmacao)) {
            $this->falharCadastro('Informe dados válidos para criar sua conta.');
        }

        $nome = trim($nome);
        $login = trim($login);

        if (preg_match('/^.{1,120}$/us', $nome) !== 1 || preg_match('/^.{1,60}$/us', $login) !== 1) {
            $this->falharCadastro('Informe um nome e usuário válidos.');
        }

        if (preg_match_all('/./us', $senha, $caracteresSenha) === false || count($caracteresSenha[0]) < 8) {
            $this->falharCadastro('A senha deve ter pelo menos 8 caracteres.');
        }

        if ($senha !== $confirmacao) {
            $this->falharCadastro('As senhas informadas não coincidem.');
        }

        try {
            (new UsuarioSistemaDAO())->criar($nome, $login, $senha);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $this->falharCadastro('Este nome de usuário já está em uso.');
            }

            http_response_code(500);
            error_log('Falha ao cadastrar usuário do sistema: ' . $e->getMessage());
            $this->falharCadastro('Não foi possível concluir o cadastro. Tente novamente.');
        }

        header('Location: ' . urlBase() . '/view/auth/login.php?msg=registrado', true, 302);
        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        header('Location: ' . urlBase() . '/view/auth/login.php?msg=saiu', true, 302);
        exit;
    }

    private function falharCadastro(string $mensagem): void
    {
        $_SESSION['erro_cadastro'] = $mensagem;
        header('Location: ' . urlBase() . '/view/auth/register.php', true, 302);
        exit;
    }

    /** Marca a falha com HTTP 401 e volta ao formulário. */
    private function falhar(string $mensagem, string $motivo): void
    {
        http_response_code(401);
        $_SESSION['erro_login'] = $mensagem;
        header('Location: ' . urlBase() . '/view/auth/login.php?erro=' . urlencode($motivo), true, 302);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController();
    $acao = $_POST['acao'] ?? 'login';

    match ($acao) {
        'logout' => $auth->logout(),
        'registrar' => $auth->registrar(),
        default  => $auth->login(),
    };
    exit;
}

// Logout também por GET, para o link do menu funcionar
if (($_GET['acao'] ?? '') === 'logout') {
    (new AuthController())->logout();
}
