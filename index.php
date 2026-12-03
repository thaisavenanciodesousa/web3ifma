<?php
/**
 * Front controller for the authenticated study modules.
 */

require_once __DIR__ . '/config/Session.php';
require_once __DIR__ . '/config/View.php';
exigirLogin();
define('APP_BOOTSTRAPPED', true);

$rotas = [
    'home' => '/view/home.php',
    'materias' => '/view/materias.php',
    'atividades' => '/view/atividades.php',
    'conteudos' => '/view/conteudos.php',
    'progresso' => '/view/progresso.php',
];

$paginaSolicitada = $_GET['page'] ?? 'home';
$page = is_string($paginaSolicitada) && isset($rotas[$paginaSolicitada])
    ? $paginaSolicitada
    : 'home';
$view = __DIR__ . $rotas[$page];
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require_once __DIR__ . '/view/includes/header.php';
require_once $view;
require_once __DIR__ . '/view/includes/footer.php';

