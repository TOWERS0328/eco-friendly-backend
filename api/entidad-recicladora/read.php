<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "../../models/EntidadRecicladora.php";

$database = new Database();
$db = $database->getConnection();

$entidad = new EntidadRecicladora($db);
$stmt = $entidad->getAll();
$num = $stmt->rowCount();

if ($num > 0) {
    $entidades_arr = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $entidades_arr[] = [
            "id_entidad" => $id_entidad,
            "nombre" => $nombre,
            "contacto" => $contacto,
            "direccion" => $direccion
        ];
    }

    echo json_encode($entidades_arr);
} else {
    echo json_encode(["message" => "No hay entidades registradas."]);
}
?>
