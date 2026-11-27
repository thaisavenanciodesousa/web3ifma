<?php
require_once __DIR__ . '/../../config/Session.php';

// Já logado? vai direto para a home
if (usuarioLogado()) {
    header('Location: ' . urlBase() . '/index.php');
    exit;
}

$erro = $_SESSION['erro_login'] ?? null;
unset($_SESSION['erro_login']);
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar — Sistema de Gestão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-dark d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock-fill text-primary" style="font-size:2.5rem"></i>
                        <h1 class="h4 mt-2 mb-1">Sistema de Gestão</h1>
                        <p class="text-muted small mb-0">Acesso restrito — Grupo C</p>
                    </div>

                    <?php if ($msg === 'saiu'): ?>
                        <div class="alert alert-info py-2 small">
                            <i class="bi bi-box-arrow-right me-1"></i> Sessão encerrada.
                        </div>
                    <?php endif; ?>

                    <?php if ($erro): ?>
                        <div class="alert alert-danger py-2 small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
                            <?php if (($_GET['erro'] ?? '') === 'credenciais'): ?>
                                <div class="mt-1 text-muted" style="font-size:.75rem">
                                    HTTP 401 — tentativa registrada.
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="../../controller/AuthController.php" autocomplete="on">
                        <?= csrfCampo() ?>
                        <input type="hidden" name="acao" value="login">

                        <div class="mb-3">
                            <label for="login" class="form-label">Usuário</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" id="login" name="login"
                                       placeholder="maria, thaisa, daniel, keliane"
                                       required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="senha" class="form-label">Senha</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                <input type="password" class="form-control" id="senha" name="senha"
                                       placeholder="••••••••" required>
                                <button class="btn btn-outline-secondary" type="button"
                                        onclick="const c=document.getElementById('senha');
                                                 c.type = c.type === 'password' ? 'text' : 'password';">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Entrar
                        </button>
                    </form>
                </div>
            </div>

            <p class="text-center text-white-50 small mt-3 mb-0">
                HTTP/1.1 sobre TCP · porta <?= (($_SERVER['SERVER_PORT'] ?? 80) == 443) ? '443 (HTTPS)' : '80' ?>
            </p>
        </div>
    </div>
</div>
</body>
</html>
