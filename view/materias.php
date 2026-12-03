<?php
require_once __DIR__ . '/../config/Session.php';
if (!defined('APP_BOOTSTRAPPED')) {
    header('Location: ' . urlBase() . '/index.php');
    exit;
}

require_once __DIR__ . '/../dao/MateriaDAO.php';

$dao = new MateriaDAO();
$usuarioId = (int) (usuarioLogado()['id'] ?? 0);
$materias = $dao->listarPorUsuario($usuarioId);
$editId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$materiaEdicao = $editId !== false && $editId > 0
    ? $dao->buscarPorId((int) $editId, $usuarioId)
    : null;
?>
<div class="card study-card shadow-sm mb-4">
    <div class="card-body p-4">
        <h2 class="h5 mb-3"><?= $materiaEdicao ? 'Editar matéria' : 'Cadastrar matéria' ?></h2>
        <form method="POST" action="controller/EstudoController.php">
            <?= csrfCampo() ?>
            <input type="hidden" name="acao" value="materia_salvar">
            <?php if ($materiaEdicao): ?>
                <input type="hidden" name="id" value="<?= e($materiaEdicao['id']) ?>">
            <?php endif; ?>
            <div class="mb-3">
                <label for="nome" class="form-label">Nome da matéria</label>
                <input type="text" class="form-control" id="nome" name="nome" maxlength="120"
                       placeholder="Ex.: Engenharia de Software"
                       value="<?= e($materiaEdicao['nome'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" id="descricao" name="descricao" rows="3"
                          placeholder="Descrição da matéria..."><?= e($materiaEdicao['descricao'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i><?= $materiaEdicao ? 'Salvar alterações' : 'Cadastrar matéria' ?>
            </button>
            <?php if ($materiaEdicao): ?>
                <a href="index.php?page=materias" class="btn btn-outline-secondary">Cancelar</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="h5 mb-0">Matérias cadastradas (<?= count($materias) ?>)</h2>
</div>

<?php if (!$materias): ?>
    <div class="card study-card shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-book text-muted fs-1"></i>
            <p class="text-muted mt-2 mb-0">Você ainda não cadastrou matérias.</p>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($materias as $materia): ?>
            <div class="col-12">
                <article class="card study-card shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                            <div>
                                <h3 class="h6 fw-semibold"><?= e($materia['nome']) ?></h3>
                                <p class="text-muted mb-0"><?= nl2br(e($materia['descricao'] ?: 'Sem descrição.')) ?></p>
                            </div>
                            <div class="d-flex gap-2 align-items-start flex-shrink-0">
                                <a href="index.php?page=materias&id=<?= e($materia['id']) ?>"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil me-1"></i>Editar
                                </a>
                                <form method="POST" action="controller/EstudoController.php"
                                      onsubmit="return confirm('Excluir esta matéria também excluirá suas atividades e conteúdos. Continuar?');">
                                    <?= csrfCampo() ?>
                                    <input type="hidden" name="acao" value="materia_excluir">
                                    <input type="hidden" name="id" value="<?= e($materia['id']) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash me-1"></i>Excluir
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
