<?php
class Coordinador {
    private $conn;
    private $table_name = "coordinadores";

    public $id_coordinador;
    public $nombre;
    public $correo;
    public $contrasena;
    public $foto_perfil;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener todos los coordinadores
    public function getAll() {
        $query = "SELECT id_coordinador, nombre, correo, foto_perfil FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Verificar login
    public function login() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE correo = :correo LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // Validar contraseña encriptada
            if (password_verify($this->contrasena, $row['contrasena'])) {
                $this->id_coordinador = $row['id_coordinador'];
                $this->nombre = $row['nombre'];
                $this->correo = $row['correo'];
                $this->foto_perfil = $row['foto_perfil'];
                return true;
            }
        }
        return false;
    }
}
?>
