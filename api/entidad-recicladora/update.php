<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");

include_once "../../config/database.php";
include_once "../../models/EntidadRecicladora.php";

$database = new Database();
$db = $database->getConnection();

$entidad = new EntidadRecicladora($db);
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_entidad) && !empty($data->nombre) && !empty($data->contacto) && !empty($data->direccion)) {
    $entidad->id_entidad = $data->id_entidad;
    $entidad->nombre = $data->nombre;
    $entidad->contacto = $data->contacto;
    $entidad->direccion = $data->direccion;

    if ($entidad->update()) {
        http_response_code(200);
        echo json_encode(["message" => "Entidad recicladora actualizada correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al actualizar la entidad."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Datos incompletos."]);
}
?>
