<?php
/**
 * Front controller.
 *
 * A única mudança em relação ao original: exige login antes de
 * renderizar qualquer página interna. Sem sessão, o usuário é
 * redirecionado para /view/auth/login.php (HTTP 302).
 */

require_once __DIR__ . '/config/Session.php';
exigirLogin();

$rotas = ['usuarioCreate' => '/view/usuario/create.php',
          'usuarioEdit'   => '/view/usuario/edit.php',
          'usuarioList'   => '/view/usuario/list.php',
          'clienteCreate' => '/view/cliente/create.php',
          'clienteEdit'   => '/view/cliente/edit.php',
          'clienteList'   => '/view/cliente/list.php',
          'home'   => '/view/home.php'];

$page = $_GET['page'] ?? 'home';
$view = __DIR__ . ($rotas[$page] ?? $rotas['home']);

require_once __DIR__ . '/view/includes/header.php';
require_once file_exists($view) ? $view : $rotas['home'];
require_once __DIR__ . '/view/includes/footer.php';

