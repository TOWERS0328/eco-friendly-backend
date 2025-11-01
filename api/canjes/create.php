<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once "../../config/database.php";
include_once "../../models/Canje.php";

$database = new Database();
$db = $database->getConnection();

$canje = new Canje($db);
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_estudiante) && !empty($data->id_premio)) {
    $canje->id_estudiante = $data->id_estudiante;
    $canje->id_premio = $data->id_premio;
    $canje->fecha_canje = date("Y-m-d H:i:s");
    $canje->estado = $data->estado ?? "pendiente";

    if ($canje->create()) {
        http_response_code(201);
        echo json_encode(["message" => "Canje registrado correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al registrar el canje."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Datos incompletos (id_estudiante o id_premio)."]);
}
?>
