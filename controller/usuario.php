<?php

require_once("../config/sesion.php");
requerir_login_ajax();

header("Content-Type: application/json; charset=utf-8");

$usuario = new Usuario();
$op = $_GET["op"] ?? "";

function responder($status, $message)
{
    echo json_encode(["status" => $status, "message" => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

function fecha($f)
{
    return $f ? date("d/m/Y H:i", strtotime($f)) : "-";
}

switch ($op) {

    case "listar":
        $datos = $usuario->get_usuarios($_GET["buscar"] ?? "");
        $data = [];

        foreach ($datos as $row) {
            $id = (int)$row["usu_id"];
            $data[] = [
                $id,
                esc($row["usu_nom"]),
                esc($row["usu_sesion"]),
                fecha($row["fech_crea"]),
                fecha($row["fech_modi"]),
                '<span class="badge badge-success">Activo</span>',
                '<button type="button" onclick="editar(' . $id . ');" class="btn btn-primary btn-icon rounded-0 mg-r-5" title="Editar"><div><i class="fa fa-pencil"></i></div></button>'
                . '<button type="button" onclick="eliminar(' . $id . ');" class="btn btn-danger btn-icon rounded-0" title="Eliminar"><div><i class="fa fa-trash"></i></div></button>',
            ];
        }

        echo json_encode([
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data,
        ], JSON_UNESCAPED_UNICODE);
        break;

    case "guardaryeditar":
        $usu_id     = trim($_POST["usu_id"] ?? "");
        $usu_nom    = trim($_POST["usu_nom"] ?? "");
        $usu_sesion = trim($_POST["usu_sesion"] ?? "");
        $usu_clave  = $_POST["usu_clave"] ?? "";

        if ($usu_nom === "" || $usu_sesion === "") {
            responder("error", "Complete todos los campos obligatorios.");
        }
        if (longitud($usu_nom) > 150 || longitud($usu_sesion) > 150) {
            responder("error", "Nombre y usuario no pueden superar 150 caracteres.");
        }
        if (preg_match('/\s/', $usu_sesion)) {
            responder("error", "El nombre de sesión no puede contener espacios.");
        }

        if ($usu_id === "") {
            // ----- Registro -----
            if ($usu_clave === "") {
                responder("error", "La contraseña es obligatoria para registrar.");
            }
            if (strlen($usu_clave) < 4) {
                responder("error", "La contraseña debe tener al menos 4 caracteres.");
            }
            if ($usuario->existe_sesion($usu_sesion)) {
                responder("error", "El nombre de sesión ya está registrado.");
            }
            $usuario->insert_usuario($usu_nom, $usu_sesion, $usu_clave);
            responder("success", "El usuario se registró correctamente.");
        }

        // ----- Edición -----
        if (!$usuario->get_usuario_activo_x_id($usu_id)) {
            responder("error", "El usuario no existe o fue eliminado.");
        }
        if ($usu_clave !== "" && strlen($usu_clave) < 4) {
            responder("error", "La contraseña debe tener al menos 4 caracteres.");
        }
        if ($usuario->existe_sesion($usu_sesion, $usu_id)) {
            responder("error", "El nombre de sesión ya está registrado.");
        }
        $usuario->update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave);
        responder("success", "El usuario se actualizó correctamente.");
        break;

    case "mostrar":
        $u = $usuario->get_usuario_activo_x_id($_POST["usu_id"] ?? "");
        if (!$u) {
            responder("error", "No se encontró el usuario.");
        }
        // Nunca se devuelve la contraseña almacenada
        echo json_encode([
            "status" => "success",
            "usu_id" => $u["usu_id"],
            "usu_nom" => $u["usu_nom"],
            "usu_sesion" => $u["usu_sesion"],
        ], JSON_UNESCAPED_UNICODE);
        break;

    case "eliminar":
        $usu_id = $_POST["usu_id"] ?? "";
        if ($usu_id === "") {
            responder("error", "No se recibió el ID del usuario.");
        }
        if ((int)$usu_id === (int)$_SESSION["usu_id"]) {
            responder("error", "No puede eliminar el usuario con el que inició sesión.");
        }
        if ($usuario->delete_usuario($usu_id)) {
            responder("success", "El usuario fue eliminado correctamente.");
        }
        responder("error", "No se pudo eliminar el usuario.");
        break;

    default:
        responder("error", "Operación no válida.");
}
