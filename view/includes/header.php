<?php
require_once __DIR__ . '/../../config/Session.php';
if (!defined('APP_BOOTSTRAPPED')) {
    header('Location: ' . urlBase() . '/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .study-sidebar { min-height: 100vh; }
        .study-sidebar .nav-link { border-radius: .75rem; }
        .study-sidebar .nav-link.active { background: #e8f0ff; color: #174ea6 !important; }
        .study-card { border: 0; border-radius: 1rem; }
        @media (max-width: 767.98px) {
            .study-sidebar { min-height: auto; }
        }
    </style>
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row min-vh-100">
        <?php
        $menu = [
            'home' => ['Início', 'bi-grid-1x2'],
            'materias' => ['Minhas matérias', 'bi-book'],
            'atividades' => ['Atividades', 'bi-list-check'],
            'conteudos' => ['Conteúdos', 'bi-journal-text'],
            'progresso' => ['Meu progresso', 'bi-bar-chart'],
        ];
        $usuarioAtual = usuarioLogado();
        ?>
        <nav class="col-md-3 col-lg-2 d-md-block bg-white border-end p-3 study-sidebar">
            <a href="index.php" class="d-flex align-items-center gap-2 text-decoration-none text-dark fs-5 fw-semibold pb-3 border-bottom">
                <i class="bi bi-mortarboard text-primary"></i> StudyManager
            </a>

            <ul class="nav nav-pills flex-column gap-1 mt-3">
                <?php foreach ($menu as $pagina => [$rotulo, $icone]): ?>
                <li class="nav-item mb-1">
                    <a href="index.php<?= $pagina === 'home' ? '' : '?page=' . e($pagina) ?>"
                       class="nav-link <?= $page === $pagina ? 'active' : 'text-dark' ?>">
                        <i class="bi <?= e($icone) ?> me-2"></i><?= e($rotulo) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>

            <?php if ($usuarioAtual): ?>
                <div class="mt-4 pt-3 border-top">
                    <div class="small text-muted mb-2">
                        <i class="bi bi-person-circle me-1"></i>
                        <?= e($usuarioAtual['nome']) ?>
                    </div>
                    <a href="controller/AuthController.php?acao=logout" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Sair
                    </a>
                </div>
            <?php endif; ?>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <span class="text-muted small">Seu espaço de aprendizagem</span>
                    <h1 class="h3 mb-0"><?= e($menu[$page][0]) ?></h1>
                </div>
            </div>
            <?php if (is_array($flash) && isset($flash['tipo'], $flash['mensagem'])): ?>
                <div class="alert alert-<?= e($flash['tipo']) ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['mensagem']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            <?php endif; ?>