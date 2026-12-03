<?php
require_once __DIR__ . '/../config/Session.php';
if (!defined('APP_BOOTSTRAPPED')) {
    header('Location: ' . urlBase() . '/index.php');
    exit;
}

require_once __DIR__ . '/../dao/MateriaDAO.php';
require_once __DIR__ . '/../dao/AtividadeDAO.php';

$usuarioId = (int) (usuarioLogado()['id'] ?? 0);
$materias = (new MateriaDAO())->listarPorUsuario($usuarioId);
$dao = new AtividadeDAO();
$atividades = $dao->listarPorUsuario($usuarioId);
$editId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$atividadeEdicao = $editId !== false && $editId > 0
    ? $dao->buscarPorId((int) $editId, $usuarioId)
    : null;
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card study-card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 mb-3"><?= $atividadeEdicao ? 'Editar atividade' : 'Cadastrar atividade' ?></h2>
                <?php if (!$materias): ?>
                    <p class="text-muted">Cadastre uma matéria antes de criar atividades.</p>
                    <a href="index.php?page=materias" class="btn btn-primary">Cadastrar matéria</a>
                <?php else: ?>
                    <form method="POST" action="controller/EstudoController.php">
                        <?= csrfCampo() ?>
                        <input type="hidden" name="acao" value="atividade_salvar">
                        <?php if ($atividadeEdicao): ?>
                            <input type="hidden" name="id" value="<?= e($atividadeEdicao['id']) ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label for="titulo" class="form-label">Atividade</label>
                            <input type="text" class="form-control" id="titulo" name="titulo"
                                   maxlength="160" placeholder="Ex.: Entregar trabalho" required
                                   value="<?= e($atividadeEdicao['titulo'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label for="materia_id" class="form-label">Matéria</label>
                            <select class="form-select" id="materia_id" name="materia_id" required>
                                <option value="">Selecione uma matéria</option>
                                <?php foreach ($materias as $materia): ?>
                                    <option value="<?= e($materia['id']) ?>"
                                        <?= (int) ($atividadeEdicao['materia_id'] ?? 0) === (int) $materia['id'] ? 'selected' : '' ?>>
                                        <?= e($materia['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="prazo" class="form-label">Prazo</label>
                            <input type="date" class="form-control" id="prazo" name="prazo" required
                                   value="<?= e($atividadeEdicao['prazo'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pendente" <?= ($atividadeEdicao['status'] ?? 'pendente') === 'pendente' ? 'selected' : '' ?>>Pendente</option>
                                <option value="concluida" <?= ($atividadeEdicao['status'] ?? '') === 'concluida' ? 'selected' : '' ?>>Concluída</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i><?= $atividadeEdicao ? 'Salvar alterações' : 'Cadastrar atividade' ?>
                        </button>
                        <?php if ($atividadeEdicao): ?>
                            <a href="index.php?page=atividades" class="btn btn-outline-secondary mt-2">Cancelar</a>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <h2 class="h5 mb-3">Atividades (<?= count($atividades) ?>)</h2>
        <?php if (!$atividades): ?>
            <div class="card study-card shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-list-check text-muted fs-1"></i>
                    <p class="text-muted mt-2 mb-0">Nenhuma atividade cadastrada.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="d-grid gap-3">
                <?php foreach ($atividades as $atividade): ?>
                    <?php $concluida = $atividade['status'] === 'concluida'; ?>
                    <article class="card study-card shadow-sm">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <span class="badge <?= $concluida ? 'text-bg-success' : 'text-bg-warning' ?>">
                                        <?= $concluida ? 'Concluída' : 'Pendente' ?>
                                    </span>
                                    <h3 class="h6 mt-2 mb-1"><?= e($atividade['titulo']) ?></h3>
                                    <div class="small text-muted">
                                        <i class="bi bi-book me-1"></i><?= e($atividade['materia_nome']) ?>
                                        <span class="mx-1">·</span>
                                        <i class="bi bi-calendar-event me-1"></i>Prazo: <?= e(date('d/m/Y', strtotime($atividade['prazo']))) ?>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 align-items-start flex-shrink-0">
                                    <a href="index.php?page=atividades&id=<?= e($atividade['id']) ?>"
                                       class="btn btn-sm btn-outline-secondary" aria-label="Editar atividade">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="controller/EstudoController.php"
                                          onsubmit="return confirm('Excluir esta atividade?');">
                                        <?= csrfCampo() ?>
                                        <input type="hidden" name="acao" value="atividade_excluir">
                                        <input type="hidden" name="id" value="<?= e($atividade['id']) ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Excluir atividade">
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
