<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once "../../config/database.php";
include_once "../../models/Coordinador.php";

$database = new Database();
$db = $database->getConnection();

$coordinador = new Coordinador($db);
$data = json_decode(file_get_contents("php://input"));

// Validar que se envíen datos
if (!empty($data->correo) && !empty($data->contrasena)) {
    $coordinador->correo = $data->correo;
    $coordinador->contrasena = $data->contrasena;

    if ($coordinador->login()) {
        http_response_code(200);
        echo json_encode([
            "message" => "Inicio de sesión exitoso.",
            "coordinador" => [
                "id_coordinador" => $coordinador->id_coordinador,
                "nombre" => $coordinador->nombre,
                "correo" => $coordinador->correo,
                "foto_perfil" => $coordinador->foto_perfil
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["message" => "Correo o contraseña incorrectos."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Datos incompletos."]);
}
?>
