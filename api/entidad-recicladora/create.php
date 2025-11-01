<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once "../../config/database.php";
include_once "../../models/EntidadRecicladora.php";

$database = new Database();
$db = $database->getConnection();

$entidad = new EntidadRecicladora($db);
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->nombre) && !empty($data->contacto) && !empty($data->direccion)) {
    $entidad->nombre = $data->nombre;
    $entidad->contacto = $data->contacto;
    $entidad->direccion = $data->direccion;

    if ($entidad->create()) {
        http_response_code(201);
        echo json_encode(["message" => "Entidad recicladora registrada correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al registrar la entidad."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Datos incompletos."]);
}
?>
