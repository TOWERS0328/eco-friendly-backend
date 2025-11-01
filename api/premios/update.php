<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");

include_once "../../config/database.php";
include_once "../../models/Premio.php";

$database = new Database();
$db = $database->getConnection();

$premio = new Premio($db);
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_premio)) {
    $premio->id_premio = $data->id_premio;
    $premio->nombre = $data->nombre ?? "";
    $premio->descripcion = $data->descripcion ?? "";
    $premio->puntos_requeridos = $data->puntos_requeridos ?? 0;
    $premio->imagen = $data->imagen ?? "default-premio.jpg";
    $premio->nit_empresa1 = $data->nit_empresa1 ?? null;

    if ($premio->update()) {
        http_response_code(200);
        echo json_encode(["message" => "Premio actualizado correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al actualizar el premio."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID del premio no proporcionado."]);
}
?>
