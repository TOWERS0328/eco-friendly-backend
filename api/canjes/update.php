<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");

include_once "../../config/database.php";
include_once "../../models/Canje.php";

$database = new Database();
$db = $database->getConnection();

$canje = new Canje($db);
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_canje)) {
    $canje->id_canje = $data->id_canje;
    $canje->id_estudiante = $data->id_estudiante;
    $canje->id_premio = $data->id_premio;
    $canje->fecha_canje = $data->fecha_canje;
    $canje->estado = $data->estado;

    if ($canje->update()) {
        http_response_code(200);
        echo json_encode(["message" => "Canje actualizado correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al actualizar el canje."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID del canje no proporcionado."]);
}
?>
