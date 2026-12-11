<?php
// Manejo de sesión, URL base y protección de páginas.

date_default_timezone_set('America/Asuncion');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/../model/Usuario.php';
require_once __DIR__ . '/../model/Producto.php';

define('VIEW_PATH', __DIR__ . '/../view/');

// URL base del proyecto (funciona en la raíz o en una subcarpeta del hosting)
$__script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$__base = preg_replace('#/(view|controller)/.*$#', '', $__script);
if ($__base === $__script) {
    $__base = rtrim(str_replace('\\', '/', dirname($__script)), '/');
}
define('BASE_URL', $__base);

function esc($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// ¿Hay un usuario logueado y sigue activo (est = 1) en la BD?
function sesion_valida()
{
    if (empty($_SESSION['usu_id'])) {
        return false;
    }
    $u = (new Usuario())->get_usuario_activo_x_id($_SESSION['usu_id']);
    if (!$u) {
        $_SESSION = [];
        session_destroy();
        return false;
    }
    $_SESSION['usu_nom'] = $u['usu_nom'];
    return true;
}

// Para páginas (vistas): redirige al login
function requerir_login()
{
    if (!sesion_valida()) {
        header('Location: ' . BASE_URL . '/view/login/index.php');
        exit;
    }
}

// Para controladores AJAX: responde 401 en JSON
function requerir_login_ajax()
{
    if (!sesion_valida()) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'error', 'message' => 'Sesión expirada. Inicie sesión nuevamente.']);
        exit;
    }
}

function longitud($texto)
{
    return function_exists('mb_strlen') ? mb_strlen($texto) : strlen($texto);
}
