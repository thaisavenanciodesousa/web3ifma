<?php

require_once __DIR__ . '/../config/Session.php';
require_once __DIR__ . '/../dao/MateriaDAO.php';
require_once __DIR__ . '/../dao/AtividadeDAO.php';
require_once __DIR__ . '/../dao/ConteudoDAO.php';

exigirLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

csrfValidar();

class EstudoController
{
    private int $usuarioId;

    public function __construct()
    {
        $this->usuarioId = (int) (usuarioLogado()['id'] ?? 0);
    }

    public function processar(): void
    {
        $acao = $this->postString('acao');
        $pagina = match (true) {
            str_starts_with($acao, 'materia_') => 'materias',
            str_starts_with($acao, 'atividade_') => 'atividades',
            str_starts_with($acao, 'conteudo_') => 'conteudos',
            default => '',
        };

        if ($pagina === '') {
            http_response_code(400);
            exit('Ação inválida.');
        }

        try {
            match ($acao) {
                'materia_salvar' => $this->salvarMateria(),
                'materia_excluir' => $this->excluirMateria(),
                'atividade_salvar' => $this->salvarAtividade(),
                'atividade_excluir' => $this->excluirAtividade(),
                'conteudo_salvar' => $this->salvarConteudo(),
                'conteudo_excluir' => $this->excluirConteudo(),
                default => $this->falhar($pagina, 'Ação inválida.'),
            };
        } catch (PDOException $e) {
            error_log('Falha ao salvar dados de estudo: ' . $e->getMessage());
            $this->falhar($pagina, 'Não foi possível salvar os dados. Verifique o banco e tente novamente.');
        }
    }

    private function salvarMateria(): never
    {
        $id = $this->idOpcional();
        $nome = trim($this->postString('nome'));
        $descricao = trim($this->postString('descricao'));

        if ($id === false || !$this->textoValido($nome, 120)) {
            $this->falhar('materias', 'Informe um nome de matéria com até 120 caracteres.');
        }

        if (strlen($descricao) > 65535) {
            $this->falhar('materias', 'A descrição da matéria é muito longa.');
        }

        $salvou = (new MateriaDAO())->salvar($nome, $descricao, $this->usuarioId, $id);
        if (!$salvou) {
            $this->falhar('materias', 'Matéria não encontrada ou sem permissão para alterá-la.');
        }

        $this->sucesso('materias', $id === null ? 'Matéria cadastrada.' : 'Matéria atualizada.');
    }

    private function excluirMateria(): never
    {
        $id = $this->idObrigatorio('id', 'materias');
        if (!(new MateriaDAO())->excluir($id, $this->usuarioId)) {
            $this->falhar('materias', 'Matéria não encontrada ou sem permissão para excluí-la.');
        }

        $this->sucesso('materias', 'Matéria e seus itens relacionados foram excluídos.');
    }

    private function salvarAtividade(): never
    {
        $id = $this->idOpcional();
        $materiaId = $this->idObrigatorio('materia_id', 'atividades');
        $titulo = trim($this->postString('titulo'));
        $prazo = $this->postString('prazo');
        $status = $this->postString('status');

        if ($id === false || !$this->textoValido($titulo, 160)) {
            $this->falhar('atividades', 'Informe um título com até 160 caracteres.');
        }

        if (!$this->dataValida($prazo)) {
            $this->falhar('atividades', 'Informe um prazo válido.');
        }

        if (!in_array($status, ['pendente', 'concluida'], true)) {
            $this->falhar('atividades', 'Selecione um status válido.');
        }

        $salvou = (new AtividadeDAO())->salvar(
            $materiaId,
            $titulo,
            $prazo,
            $status,
            $this->usuarioId,
            $id
        );
        if (!$salvou) {
            $this->falhar('atividades', 'Atividade ou matéria não encontrada para esta conta.');
        }

        $this->sucesso('atividades', $id === null ? 'Atividade cadastrada.' : 'Atividade atualizada.');
    }

    private function excluirAtividade(): never
    {
        $id = $this->idObrigatorio('id', 'atividades');
        if (!(new AtividadeDAO())->excluir($id, $this->usuarioId)) {
            $this->falhar('atividades', 'Atividade não encontrada ou sem permissão para excluí-la.');
        }

        $this->sucesso('atividades', 'Atividade excluída.');
    }

    private function salvarConteudo(): never
    {
        $id = $this->idOpcional();
        $materiaId = $this->idObrigatorio('materia_id', 'conteudos');
        $titulo = trim($this->postString('titulo'));
        $descricao = trim($this->postString('descricao'));

        if ($id === false || !$this->textoValido($titulo, 160)) {
            $this->falhar('conteudos', 'Informe um título com até 160 caracteres.');
        }

        if (strlen($descricao) > 65535) {
            $this->falhar('conteudos', 'A descrição do conteúdo é muito longa.');
        }

        $salvou = (new ConteudoDAO())->salvar(
            $materiaId,
            $titulo,
            $descricao,
            $this->usuarioId,
            $id
        );
        if (!$salvou) {
            $this->falhar('conteudos', 'Conteúdo ou matéria não encontrada para esta conta.');
        }

        $this->sucesso('conteudos', $id === null ? 'Conteúdo cadastrado.' : 'Conteúdo atualizado.');
    }

    private function excluirConteudo(): never
    {
        $id = $this->idObrigatorio('id', 'conteudos');
        if (!(new ConteudoDAO())->excluir($id, $this->usuarioId)) {
            $this->falhar('conteudos', 'Conteúdo não encontrado ou sem permissão para excluí-lo.');
        }

        $this->sucesso('conteudos', 'Conteúdo excluído.');
    }

    private function postString(string $campo): string
    {
        $valor = $_POST[$campo] ?? '';
        return is_string($valor) ? $valor : '';
    }

    private function idOpcional(): int|false|null
    {
        $valor = $this->postString('id');
        if ($valor === '') {
            return null;
        }

        $id = filter_var($valor, FILTER_VALIDATE_INT);
        return $id !== false && $id > 0 ? $id : false;
    }

    private function idObrigatorio(string $campo, string $pagina): int
    {
        $id = filter_var($this->postString($campo), FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            $this->falhar($pagina, 'Selecione um registro válido.');
        }

        return $id;
    }

    private function textoValido(string $valor, int $limite): bool
    {
        $quantidade = preg_match_all('/./us', $valor, $caracteres);
        return $valor !== '' && $quantidade !== false && $quantidade <= $limite;
    }

    private function dataValida(string $valor): bool
    {
        $data = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
        return $data !== false && $data->format('Y-m-d') === $valor;
    }

    private function sucesso(string $pagina, string $mensagem): never
    {
        $_SESSION['flash'] = ['tipo' => 'success', 'mensagem' => $mensagem];
        header('Location: ' . urlBase() . '/index.php?page=' . $pagina, true, 303);
        exit;
    }

    private function falhar(string $pagina, string $mensagem): never
    {
        $_SESSION['flash'] = ['tipo' => 'danger', 'mensagem' => $mensagem];
        header('Location: ' . urlBase() . '/index.php?page=' . $pagina, true, 303);
        exit;
    }
}

(new EstudoController())->processar();
