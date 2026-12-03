<?php
require_once __DIR__ . '/../config/Session.php';
if (!defined('APP_BOOTSTRAPPED')) {
    header('Location: ' . urlBase() . '/index.php');
    exit;
}

require_once __DIR__ . '/../dao/MateriaDAO.php';
require_once __DIR__ . '/../dao/ConteudoDAO.php';

$usuarioId = (int) (usuarioLogado()['id'] ?? 0);
$materias = (new MateriaDAO())->listarPorUsuario($usuarioId);
$dao = new ConteudoDAO();
$conteudos = $dao->listarPorUsuario($usuarioId);
$editId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$conteudoEdicao = $editId !== false && $editId > 0
    ? $dao->buscarPorId((int) $editId, $usuarioId)
    : null;
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card study-card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 mb-3"><?= $conteudoEdicao ? 'Editar conteúdo' : 'Cadastrar conteúdo' ?></h2>
                <?php if (!$materias): ?>
                    <p class="text-muted">Cadastre uma matéria antes de adicionar conteúdos.</p>
                    <a href="index.php?page=materias" class="btn btn-primary">Cadastrar matéria</a>
                <?php else: ?>
                    <form method="POST" action="controller/EstudoController.php">
                        <?= csrfCampo() ?>
                        <input type="hidden" name="acao" value="conteudo_salvar">
                        <?php if ($conteudoEdicao): ?>
                            <input type="hidden" name="id" value="<?= e($conteudoEdicao['id']) ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label for="titulo" class="form-label">Assunto</label>
                            <input type="text" class="form-control" id="titulo" name="titulo"
                                   maxlength="160" placeholder="Ex.: Modelagem de dados" required
                                   value="<?= e($conteudoEdicao['titulo'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label for="materia_id" class="form-label">Matéria</label>
                            <select class="form-select" id="materia_id" name="materia_id" required>
                                <option value="">Selecione uma matéria</option>
                                <?php foreach ($materias as $materia): ?>
                                    <option value="<?= e($materia['id']) ?>"
                                        <?= (int) ($conteudoEdicao['materia_id'] ?? 0) === (int) $materia['id'] ? 'selected' : '' ?>>
                                        <?= e($materia['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="descricao" class="form-label">O que precisa estudar</label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="4"
                                      placeholder="Anote os tópicos e detalhes para estudar..."><?= e($conteudoEdicao['descricao'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i><?= $conteudoEdicao ? 'Salvar alterações' : 'Cadastrar conteúdo' ?>
                        </button>
                        <?php if ($conteudoEdicao): ?>
                            <a href="index.php?page=conteudos" class="btn btn-outline-secondary mt-2">Cancelar</a>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <h2 class="h5 mb-3">Conteúdos de estudo (<?= count($conteudos) ?>)</h2>
        <?php if (!$conteudos): ?>
            <div class="card study-card shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-journal-text text-muted fs-1"></i>
                    <p class="text-muted mt-2 mb-0">Nenhum conteúdo cadastrado.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="d-grid gap-3">
                <?php foreach ($conteudos as $conteudo): ?>
                    <article class="card study-card shadow-sm">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <div class="small text-primary mb-1">
                                        <i class="bi bi-book me-1"></i><?= e($conteudo['materia_nome']) ?>
                                    </div>
                                    <h3 class="h6"><?= e($conteudo['titulo']) ?></h3>
                                    <p class="text-muted mb-0"><?= nl2br(e($conteudo['descricao'] ?: 'Sem descrição.')) ?></p>
                                </div>
                                <div class="d-flex gap-2 align-items-start flex-shrink-0">
                                    <a href="index.php?page=conteudos&id=<?= e($conteudo['id']) ?>"
                                       class="btn btn-sm btn-outline-secondary" aria-label="Editar conteúdo">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="controller/EstudoController.php"
                                          onsubmit="return confirm('Excluir este conteúdo?');">
                                        <?= csrfCampo() ?>
                                        <input type="hidden" name="acao" value="conteudo_excluir">
                                        <input type="hidden" name="id" value="<?= e($conteudo['id']) ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Excluir conteúdo">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
