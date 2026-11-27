<?php
/**
 * Sessão, CSRF e controle de acesso.
 *
 * ESTE É O ARQUIVO QUE EXPLICA A QUESTÃO 2.b DO SEMINÁRIO:
 * "como o login mantém o estado, se o HTTP é sem estado?"
 *
 * Resposta curta: no servidor existe uma SESSÃO (um arquivo em /var/lib/php/sessions).
 * O navegador recebe só um ID dessa sessão dentro de um cookie.
 * A cada requisição o navegador manda o cookie, o PHP acha a sessão pelo ID
 * e sabe quem é o usuário.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,        // expira quando o navegador fecha
        'path'     => '/',
        'httponly' => true,     // JavaScript NÃO consegue ler o cookie  -> mitiga XSS
        'samesite' => 'Lax',    // o cookie não vai em requisição de outro site -> mitiga CSRF
        'secure'   => isset($_SERVER['HTTPS']), // só manda por HTTPS quando existir HTTPS
    ]);
    session_start();
}

/** Usuário logado, ou null. */
function usuarioLogado(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

/** Se não houver usuário logado, manda para o login e encerra. */
function exigirLogin(): void
{
    if (!usuarioLogado()) {
        // Guarda a página que ele tentou abrir, para voltar depois do login
        $_SESSION['destino'] = $_SERVER['REQUEST_URI'] ?? '/';
        header('Location: ' . urlBase() . '/view/auth/login.php');
        exit;
    }
}

/** Descobre a URL base da aplicação (funciona com ou sem HTTPS). */
function urlBase(): string
{
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');

    // Se estivermos dentro de /controller ou /view, sobe um nível
    foreach (['/controller', '/view', '/view/auth'] as $sub) {
        if (str_ends_with($dir, $sub)) {
            $dir = substr($dir, 0, -strlen($sub));
        }
    }
    return $dir;
}

/* ------------------------------------------------------------------
 * CSRF — token para os formulários.
 * Sem isso, outro site poderia postar no nosso formulário pelo navegador
 * de um usuário já logado. Gerar o token e conferir no POST.
 * ------------------------------------------------------------------ */

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfCampo(): string
{
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
}

function csrfValidar(): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $enviado)) {
        http_response_code(419);
        exit('Sessão expirada. Recarregue a página e tente de novo.');
    }
}
