<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once "../../config/database.php";
include_once "../../models/Notificacion.php";

$database = new Database();
$db = $database->getConnection();

$notificacion = new Notificacion($db);
$data = json_decode(file_get_contents("php://input"));

if (
    !empty($data->id_coordinador) &&
    !empty($data->id_entidad) &&
    !empty($data->mensaje)
) {
    $notificacion->id_coordinador = $data->id_coordinador;
    $notificacion->id_entidad = $data->id_entidad;
    $notificacion->mensaje = $data->mensaje;
    $notificacion->fecha_envio = date("Y-m-d");
    $notificacion->hora_envio = date("H:i:s");

    if ($notificacion->create()) {
        http_response_code(201);
        echo json_encode(["message" => "Notificación registrada correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al registrar la notificación."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Datos incompletos."]);
}
?>
