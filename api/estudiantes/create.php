<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once "../../config/database.php";
include_once "../../models/Estudiante.php";

$database = new Database();
$db = $database->getConnection();

$estudiante = new Estudiante($db);

$data = json_decode(file_get_contents("php://input"));

// Validar campos obligatorios
if (
    !empty($data->nombre) &&
    !empty($data->apellido) &&
    !empty($data->cedula) &&
    !empty($data->correo) &&
    !empty($data->carrera) &&
    !empty($data->contrasena)
) {
    // Lista de géneros válidos
    $generos_validos = ["Masculino", "Femenino", "Otros", "Prefiero no decirlo"];

    // Validar género
    $genero = $data->genero ?? "Prefiero no decirlo";
    if (!in_array($genero, $generos_validos)) {
        http_response_code(400);
        echo json_encode([
            "message" => "Género no válido. Opciones permitidas: Masculino, Femenino, Otros, Prefiero no decirlo."
        ]);
        exit;
    }

    // Asignar valores
    $estudiante->nombre = $data->nombre;
    $estudiante->apellido = $data->apellido;
    $estudiante->cedula = $data->cedula;
    $estudiante->genero = $genero;
    $estudiante->correo = $data->correo;
    $estudiante->carrera = $data->carrera;
    $estudiante->contrasena = password_hash($data->contrasena, PASSWORD_BCRYPT);
    $estudiante->puntos_acumulados = $data->puntos_acumulados ?? 0;
    $estudiante->foto_perfil = $data->foto_perfil ?? "default.jpg";

    // Crear estudiante
    if ($estudiante->create()) {
        http_response_code(201);
        echo json_encode(["message" => "Estudiante registrado correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al registrar el estudiante."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Datos incompletos."]);
}
?>
