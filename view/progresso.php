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
$atividadeDAO = new AtividadeDAO();
$atividades = $atividadeDAO->listarPorUsuario($usuarioId);
$resumo = $atividadeDAO->resumoPorUsuario($usuarioId);
$percentual = $resumo['total'] > 0
    ? (int) round($resumo['concluidas'] / $resumo['total'] * 100)
    : 0;
$concluidas = array_filter($atividades, static fn(array $atividade): bool => $atividade['status'] === 'concluida');
$pendentes = array_filter($atividades, static fn(array $atividade): bool => $atividade['status'] === 'pendente');
?>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card study-card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Matérias cadastradas</div>
            <div class="fs-3 fw-semibold"><?= count($materias) ?></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card study-card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Atividades concluídas</div>
            <div class="fs-3 fw-semibold text-success"><?= $resumo['concluidas'] ?></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card study-card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Atividades pendentes</div>
            <div class="fs-3 fw-semibold text-warning"><?= $resumo['pendentes'] ?></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card study-card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Conclusão geral</div>
            <div class="fs-3 fw-semibold"><?= $percentual ?>%</div>
        </div></div>
    </div>
</div>

<section class="card study-card shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between mb-2">
            <h2 class="h5 mb-0">Progresso das atividades</h2>
            <span class="text-muted"><?= $resumo['concluidas'] ?> de <?= $resumo['total'] ?></span>
        </div>
        <div class="progress" role="progressbar" aria-label="Percentual de atividades concluídas"
             aria-valuenow="<?= $percentual ?>" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar bg-success" style="width: <?= $percentual ?>%"><?= $percentual ?>%</div>
        </div>
        <?php if ($resumo['total'] === 0): ?>
            <p class="text-muted small mt-2 mb-0">Cadastre atividades para acompanhar seu progresso.</p>
        <?php endif; ?>
    </div>
</section>

<div class="row g-4">
    <section class="col-lg-6">
        <div class="card study-card shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Pendentes (<?= count($pendentes) ?>)</h2>
                <?php if (!$pendentes): ?>
                    <p class="text-muted mb-0">Nenhuma atividade pendente.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($pendentes as $atividade): ?>
                            <li class="list-group-item px-0">
                                <div class="fw-semibold"><?= e($atividade['titulo']) ?></div>
                                <div class="small text-muted">
                                    <?= e($atividade['materia_nome']) ?> · Prazo <?= e(date('d/m/Y', strtotime($atividade['prazo']))) ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <section class="col-lg-6">
        <div class="card study-card shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Concluídas (<?= count($concluidas) ?>)</h2>
                <?php if (!$concluidas): ?>
                    <p class="text-muted mb-0">Você ainda não concluiu atividades.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($concluidas as $atividade): ?>
                            <li class="list-group-item px-0">
                                <div class="fw-semibold"><i class="bi bi-check-circle-fill text-success me-1"></i><?= e($atividade['titulo']) ?></div>
                                <div class="small text-muted"><?= e($atividade['materia_nome']) ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<section class="card study-card shadow-sm mt-4">
    <div class="card-body p-4">
        <h2 class="h5 mb-3">Matérias acompanhadas</h2>
        <?php if (!$materias): ?>
            <p class="text-muted mb-0">Cadastre matérias para organizar seus estudos.</p>
        <?php else: ?>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($materias as $materia): ?>
                    <span class="badge rounded-pill text-bg-light border text-dark p-2">
                        <i class="bi bi-book me-1"></i><?= e($materia['nome']) ?>
                    </span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
