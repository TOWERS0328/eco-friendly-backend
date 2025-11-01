<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");

include_once "../../config/database.php";
include_once "../../models/Residuo.php";

$database = new Database();
$db = $database->getConnection();

$residuo = new Residuo($db);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_residuo)) {
    $residuo->id_residuo = $data->id_residuo;
    $residuo->peso = $data->peso;
    $residuo->tipo = $data->tipo;
    $residuo->descripcion = $data->descripcion;
    $residuo->fecha_registro = $data->fecha_registro;
    $residuo->hora_registro = $data->hora_registro;
    $residuo->puntos_asignados = $data->puntos_asignados;
    $residuo->estado = $data->estado;

    if ($residuo->update()) {
        echo json_encode(["message" => "Residuo actualizado correctamente."]);
    } else {
        echo json_encode(["message" => "Error al actualizar el residuo."]);
    }
} else {
    echo json_encode(["message" => "ID no proporcionado."]);
}
?>
