<?php

require_once("../config/sesion.php");

$usuario = new Usuario();
$op = $_GET["op"] ?? "";

function responder($status, $message, $extra = [])
{
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode(array_merge(["status" => $status, "message" => $message], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

switch ($op) {

    case "login":
        $sesion = trim($_POST["usu_sesion"] ?? "");
        $clave  = $_POST["usu_clave"] ?? "";

        if ($sesion === "" || $clave === "") {
            responder("error", "Ingrese su usuario y contraseña.");
        }

        $u = $usuario->login($sesion, $clave);
        if (!$u) {
            responder("error", "Usuario o contraseña incorrectos.");
        }

        session_regenerate_id(true);
        $_SESSION["usu_id"]     = $u["usu_id"];
        $_SESSION["usu_nom"]    = $u["usu_nom"];
        $_SESSION["usu_sesion"] = $u["usu_sesion"];

        responder("success", "Bienvenido", ["redirect" => BASE_URL . "/index.php"]);
        break;

    // Solo disponible mientras NO exista ningún usuario activo (primer acceso)
    case "registrar_inicial":
        if ($usuario->contar_activos() > 0) {
            responder("error", "Ya existen usuarios registrados. Inicie sesión.");
        }

        $nom    = trim($_POST["usu_nom"] ?? "");
        $sesion = trim($_POST["usu_sesion"] ?? "");
        $clave  = $_POST["usu_clave"] ?? "";

        if ($nom === "" || $sesion === "" || $clave === "") {
            responder("error", "Complete todos los campos obligatorios.");
        }
        if (strlen($clave) < 4) {
            responder("error", "La contraseña debe tener al menos 4 caracteres.");
        }

        $usuario->insert_usuario($nom, $sesion, $clave);
        responder("success", "Usuario creado. Ya puede iniciar sesión.");
        break;

    case "logout":
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $p = session_get_cookie_params();
            setcookie(session_name(), "", time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
        }
        session_destroy();
        header("Location: " . BASE_URL . "/view/login/index.php");
        exit;

    default:
        responder("error", "Operación no válida.");
}
