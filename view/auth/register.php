<?php
require_once __DIR__ . '/../../config/Session.php';

if (usuarioLogado()) {
    header('Location: ' . urlBase() . '/index.php');
    exit;
}

$erro = $_SESSION['erro_cadastro'] ?? null;
unset($_SESSION['erro_cadastro']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar — Sistema de Gestão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body.register-page {
            background-color: #0b1622;
            background-image: url('../../assets/img/login-bg.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
    </style>
</head>
<body class="register-page d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4 bg-white rounded-2">
                    <div class="text-center mb-4">
                        <i class="bi bi-person-plus-fill text-primary" style="font-size:2.5rem"></i>
                        <h1 class="h4 mt-2 mb-0">Criar conta</h1>
                    </div>

                    <?php if ($erro): ?>
                        <div class="alert alert-danger py-2 small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="../../controller/AuthController.php" autocomplete="on">
                        <?= csrfCampo() ?>
                        <input type="hidden" name="acao" value="registrar">

                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome completo</label>
                            <input type="text" class="form-control" id="nome" name="nome"
                                   maxlength="120" autocomplete="name" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="login" class="form-label">Usuário</label>
                            <input type="text" class="form-control" id="login" name="login"
                                   maxlength="60" autocomplete="username" required>
                        </div>

                        <div class="mb-3">
                            <label for="senha" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="senha" name="senha"
                                   minlength="8" autocomplete="new-password" required>
                            <div class="form-text">Use pelo menos 8 caracteres.</div>
                        </div>

                        <div class="mb-3">
                            <label for="confirmacao_senha" class="form-label">Confirme a senha</label>
                            <input type="password" class="form-control" id="confirmacao_senha"
                                   name="confirmacao_senha" minlength="8"
                                   autocomplete="new-password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-person-check me-1"></i> Criar conta
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="login.php" class="small">Já tem uma conta? Entrar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
