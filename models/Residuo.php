<?php
class Residuo {
    private $conn;
    private $table_name = "residuos";

    public $id_residuo;
    public $peso;
    public $tipo;
    public $descripcion;
    public $fecha_registro;
    public $hora_registro;
    public $puntos_asignados;
    public $estado; // pendiente o verificado

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener todos los residuos
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id_residuo DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Obtener residuo por ID
    public function getById() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_residuo = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_residuo);
        $stmt->execute();
        return $stmt;
    }

    // Crear nuevo residuo
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
            (peso, tipo, descripcion, fecha_registro, hora_registro, puntos_asignados, estado)
            VALUES (:peso, :tipo, :descripcion, :fecha_registro, :hora_registro, :puntos_asignados, :estado)";

        $stmt = $this->conn->prepare($query);

        // Sanitizar datos
        $this->peso = htmlspecialchars(strip_tags($this->peso));
        $this->tipo = htmlspecialchars(strip_tags($this->tipo));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
        $this->fecha_registro = htmlspecialchars(strip_tags($this->fecha_registro));
        $this->hora_registro = htmlspecialchars(strip_tags($this->hora_registro));
        $this->puntos_asignados = htmlspecialchars(strip_tags($this->puntos_asignados));
        $this->estado = htmlspecialchars(strip_tags($this->estado));

        // Asignar valores
        $stmt->bindParam(":peso", $this->peso);
        $stmt->bindParam(":tipo", $this->tipo);
        $stmt->bindParam(":descripcion", $this->descripcion);
        $stmt->bindParam(":fecha_registro", $this->fecha_registro);
        $stmt->bindParam(":hora_registro", $this->hora_registro);
        $stmt->bindParam(":puntos_asignados", $this->puntos_asignados);
        $stmt->bindParam(":estado", $this->estado);

        return $stmt->execute();
    }

    // Actualizar residuo
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET
                      peso = :peso,
                      tipo = :tipo,
                      descripcion = :descripcion,
                      fecha_registro = :fecha_registro,
                      hora_registro = :hora_registro,
                      puntos_asignados = :puntos_asignados,
                      estado = :estado
                  WHERE id_residuo = :id_residuo";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":peso", $this->peso);
        $stmt->bindParam(":tipo", $this->tipo);
        $stmt->bindParam(":descripcion", $this->descripcion);
        $stmt->bindParam(":fecha_registro", $this->fecha_registro);
        $stmt->bindParam(":hora_registro", $this->hora_registro);
        $stmt->bindParam(":puntos_asignados", $this->puntos_asignados);
        $stmt->bindParam(":estado", $this->estado);
        $stmt->bindParam(":id_residuo", $this->id_residuo);

        return $stmt->execute();
    }

    // Eliminar residuo
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_residuo = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_residuo);
        return $stmt->execute();
    }
}
?>
