<?php
class Premio {
    private $conn;
    private $table_name = "premios";

    public $id_premio;
    public $nombre;
    public $descripcion;
    public $puntos_requeridos;
    public $imagen;
    public $nit_empresa1; // Relación con la empresa

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener todos los premios
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Obtener premio por ID
    public function getById() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_premio = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_premio);
        $stmt->execute();
        return $stmt;
    }

    // Crear nuevo premio
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
            (nombre, descripcion, puntos_requeridos, imagen, nit_empresa1) 
            VALUES (:nombre, :descripcion, :puntos_requeridos, :imagen, :nit_empresa1)";
        $stmt = $this->conn->prepare($query);

        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
        $this->puntos_requeridos = htmlspecialchars(strip_tags($this->puntos_requeridos));
        $this->imagen = htmlspecialchars(strip_tags($this->imagen));
        $this->nit_empresa1 = htmlspecialchars(strip_tags($this->nit_empresa1));

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":descripcion", $this->descripcion);
        $stmt->bindParam(":puntos_requeridos", $this->puntos_requeridos);
        $stmt->bindParam(":imagen", $this->imagen);
        $stmt->bindParam(":nit_empresa1", $this->nit_empresa1);

        return $stmt->execute();
    }

    // Actualizar premio
    public function update() {
        $query = "UPDATE " . $this->table_name . "
            SET nombre = :nombre,
                descripcion = :descripcion,
                puntos_requeridos = :puntos_requeridos,
                imagen = :imagen,
                nit_empresa1 = :nit_empresa1
            WHERE id_premio = :id_premio";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":descripcion", $this->descripcion);
        $stmt->bindParam(":puntos_requeridos", $this->puntos_requeridos);
        $stmt->bindParam(":imagen", $this->imagen);
        $stmt->bindParam(":nit_empresa1", $this->nit_empresa1);
        $stmt->bindParam(":id_premio", $this->id_premio);

        return $stmt->execute();
    }

    // Eliminar premio
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_premio = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_premio);
        return $stmt->execute();
    }
}
?>
