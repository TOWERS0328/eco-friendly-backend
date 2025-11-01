<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once "../../config/database.php";
include_once "../../models/Premio.php";

$database = new Database();
$db = $database->getConnection();

$premio = new Premio($db);
$data = json_decode(file_get_contents("php://input"));

if (
    !empty($data->nombre) &&
    !empty($data->descripcion) &&
    !empty($data->puntos_requeridos) &&
    !empty($data->nit_empresa1)
) {
    $premio->nombre = $data->nombre;
    $premio->descripcion = $data->descripcion;
    $premio->puntos_requeridos = $data->puntos_requeridos;
    $premio->imagen = $data->imagen ?? "default-premio.jpg";
    $premio->nit_empresa1 = $data->nit_empresa1;

    if ($premio->create()) {
        http_response_code(201);
        echo json_encode(["message" => "Premio registrado correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al registrar el premio."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Datos incompletos."]);
}
?>
