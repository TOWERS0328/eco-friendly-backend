<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "../../models/Estudiante.php";

$database = new Database();
$db = $database->getConnection();

$estudiante = new Estudiante($db);
$stmt = $estudiante->getAll();
$num = $stmt->rowCount();

if ($num > 0) {
    $estudiantes_arr = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $estudiante_item = array(
            "id_estudiantil" => $id_estudiantil,
            "nombre" => $nombre,
            "apellido" => $apellido,
            "cedula" => $cedula,
            "genero" => $genero,
            "correo" => $correo,
            "carrera" => $carrera,
            "contrasena" => $contrasena,
            "puntos_acumulados" => $puntos_acumulados,
            "foto_perfil" => $foto_perfil
        );
        array_push($estudiantes_arr, $estudiante_item);
    }

    echo json_encode($estudiantes_arr);
} else {
    echo json_encode(["message" => "No hay estudiantes registrados."]);
}
?>
