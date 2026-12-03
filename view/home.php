<?php
require_once __DIR__ . '/../config/Session.php';
if (!defined('APP_BOOTSTRAPPED')) {
    header('Location: ' . urlBase() . '/index.php');
    exit;
}

require_once __DIR__ . '/../dao/MateriaDAO.php';
require_once __DIR__ . '/../dao/AtividadeDAO.php';
require_once __DIR__ . '/../dao/ConteudoDAO.php';

$usuarioId = (int) (usuarioLogado()['id'] ?? 0);
$totalMaterias = (new MateriaDAO())->contarPorUsuario($usuarioId);
$totalConteudos = (new ConteudoDAO())->contarPorUsuario($usuarioId);
$resumoAtividades = (new AtividadeDAO())->resumoPorUsuario($usuarioId);
$percentual = $resumoAtividades['total'] > 0
    ? (int) round($resumoAtividades['concluidas'] / $resumoAtividades['total'] * 100)
    : 0;
?>
<section class="mb-4">
    <h2 class="h4">Olá, <?= e(usuarioLogado()['nome'] ?? '') ?>!</h2>
    <p class="text-muted mb-0">Organize seus estudos e acompanhe seu progresso em um só lugar.</p>
</section>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card study-card shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-book text-primary fs-4"></i>
                <div class="text-muted small mt-3">Matérias</div>
                <div class="fs-3 fw-semibold"><?= $totalMaterias ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card study-card shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-list-check text-warning fs-4"></i>
                <div class="text-muted small mt-3">Atividades pendentes</div>
                <div class="fs-3 fw-semibold"><?= $resumoAtividades['pendentes'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card study-card shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-journal-text text-success fs-4"></i>
                <div class="text-muted small mt-3">Conteúdos de estudo</div>
                <div class="fs-3 fw-semibold"><?= $totalConteudos ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card study-card shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-bar-chart text-info fs-4"></i>
                <div class="text-muted small mt-3">Atividades concluídas</div>
                <div class="fs-3 fw-semibold"><?= $percentual ?>%</div>
            </div>
        </div>
    </div>
</div>

<div class="card study-card shadow-sm">
    <div class="card-body p-4">
        <h2 class="h5 mb-3">Continue seus estudos</h2>
        <p class="text-muted">Acesse um módulo para organizar sua rotina de aprendizagem.</p>
        <div class="d-flex flex-wrap gap-2">
            <a href="index.php?page=materias" class="btn btn-primary">
                <i class="bi bi-book me-1"></i> Minhas matérias
            </a>
            <a href="index.php?page=atividades" class="btn btn-outline-primary">
                <i class="bi bi-list-check me-1"></i> Atividades
            </a>
            <a href="index.php?page=conteudos" class="btn btn-outline-primary">
                <i class="bi bi-journal-text me-1"></i> Conteúdos
            </a>
            <a href="index.php?page=progresso" class="btn btn-outline-secondary">
                <i class="bi bi-bar-chart me-1"></i> Meu progresso
            </a>
        </div>
    </div>
</div>
