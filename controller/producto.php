<?php

require_once("../config/sesion.php");
requerir_login_ajax();

header("Content-Type: application/json; charset=utf-8");

$producto = new Producto();
$op = $_GET["op"] ?? "";

function responder($status, $message)
{
    echo json_encode(["status" => $status, "message" => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

switch ($op) {

    case "listar":
        $datos = $producto->get_product();
        $data = [];

        foreach ($datos as $row) {
            $id = (int)$row["prod_id"];
            $data[] = [
                $id,
                esc($row["prod_nom"]),
                $row["fech_crea"] ? date("d/m/Y H:i", strtotime($row["fech_crea"])) : "-",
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
        $prod_id  = trim($_POST["prod_id"] ?? "");
        $prod_nom = trim($_POST["prod_nom"] ?? "");

        if ($prod_nom === "") {
            responder("error", "Ingrese el nombre del producto.");
        }
        if (longitud($prod_nom) > 150) {
            responder("error", "El nombre no puede superar 150 caracteres.");
        }

        if ($prod_id === "") {
            $producto->insert_product($prod_nom);
            responder("success", "El producto se registró correctamente.");
        }

        if (count($producto->get_producto_x_id($prod_id)) === 0) {
            responder("error", "El producto no existe o fue eliminado.");
        }
        $producto->update_product($prod_id, $prod_nom);
        responder("success", "El producto se actualizó correctamente.");
        break;

    case "mostrar":
        $datos = $producto->get_producto_x_id($_POST["prod_id"] ?? "");
        if (count($datos) === 0) {
            responder("error", "No se encontró el producto.");
        }
        echo json_encode([
            "status" => "success",
            "prod_id" => $datos[0]["prod_id"],
            "prod_nom" => $datos[0]["prod_nom"],
        ], JSON_UNESCAPED_UNICODE);
        break;

    case "eliminar":
        if ($producto->delete_product($_POST["prod_id"] ?? "")) {
            responder("success", "El producto fue eliminado correctamente.");
        }
        responder("error", "No se pudo eliminar el producto.");
        break;

    default:
        responder("error", "Operación no válida.");
}
