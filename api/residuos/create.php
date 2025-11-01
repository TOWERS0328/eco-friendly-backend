<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once "../../config/database.php";
include_once "../../models/Residuo.php";

$database = new Database();
$db = $database->getConnection();

$residuo = new Residuo($db);

// Obtener datos del cuerpo JSON
$data = json_decode(file_get_contents("php://input"));

if (
    !empty($data->peso) &&
    !empty($data->tipo) &&
    !empty($data->descripcion) &&
    !empty($data->fecha_registro) &&
    !empty($data->hora_registro)
) {
    $residuo->peso = $data->peso;
    $residuo->tipo = $data->tipo;
    $residuo->descripcion = $data->descripcion;
    $residuo->fecha_registro = $data->fecha_registro;
    $residuo->hora_registro = $data->hora_registro;
    $residuo->puntos_asignados = $data->puntos_asignados ?? 0;
    $residuo->estado = $data->estado ?? 'pendiente';

    if ($residuo->create()) {
        http_response_code(201);
        echo json_encode(["message" => "Residuo registrado correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al registrar el residuo."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Datos incompletos."]);
}
?>
