<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "../../models/Residuo.php";

$database = new Database();
$db = $database->getConnection();

$residuo = new Residuo($db);
$stmt = $residuo->getAll();
$num = $stmt->rowCount();

if ($num > 0) {
    $residuos_arr = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $residuo_item = array(
            "id_residuo" => $id_residuo,
            "peso" => $peso,
            "tipo" => $tipo,
            "descripcion" => $descripcion,
            "fecha_registro" => $fecha_registro,
            "hora_registro" => $hora_registro,
            "puntos_asignados" => $puntos_asignados,
            "estado" => $estado
        );
        array_push($residuos_arr, $residuo_item);
    }
    echo json_encode($residuos_arr);
} else {
    echo json_encode(["message" => "No hay residuos registrados."]);
}
?>
