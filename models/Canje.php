<?php
class Canje {
    private $conn;
    private $table_name = "canjes";

    public $id_canje;
    public $id_estudiante;
    public $id_premio;
    public $fecha_canje;
    public $estado;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener todos los canjes
    public function getAll() {
        $query = "SELECT c.id_canje, c.id_estudiante, e.nombre AS nombre_estudiante, 
                         c.id_premio, p.nombre AS nombre_premio, 
                         c.fecha_canje, c.estado
                  FROM " . $this->table_name . " c
                  INNER JOIN estudiantes e ON c.id_estudiante = e.id_estudiantil
                  INNER JOIN premios p ON c.id_premio = p.id_premio
                  ORDER BY c.fecha_canje DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Crear nuevo canje
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (id_estudiante, id_premio, fecha_canje, estado)
                  VALUES (:id_estudiante, :id_premio, :fecha_canje, :estado)";
        $stmt = $this->conn->prepare($query);

        $this->id_estudiante = htmlspecialchars(strip_tags($this->id_estudiante));
        $this->id_premio = htmlspecialchars(strip_tags($this->id_premio));
        $this->fecha_canje = htmlspecialchars(strip_tags($this->fecha_canje));
        $this->estado = htmlspecialchars(strip_tags($this->estado));

        $stmt->bindParam(":id_estudiante", $this->id_estudiante);
        $stmt->bindParam(":id_premio", $this->id_premio);
        $stmt->bindParam(":fecha_canje", $this->fecha_canje);
        $stmt->bindParam(":estado", $this->estado);

        return $stmt->execute();
    }

    // Actualizar canje
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET id_estudiante = :id_estudiante,
                      id_premio = :id_premio,
                      fecha_canje = :fecha_canje,
                      estado = :estado
                  WHERE id_canje = :id_canje";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_estudiante", $this->id_estudiante);
        $stmt->bindParam(":id_premio", $this->id_premio);
        $stmt->bindParam(":fecha_canje", $this->fecha_canje);
        $stmt->bindParam(":estado", $this->estado);
        $stmt->bindParam(":id_canje", $this->id_canje);

        return $stmt->execute();
    }

    // Eliminar canje
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_canje = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_canje);
        return $stmt->execute();
    }
}
?>
