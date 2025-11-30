<?php

class Database {
    private $host = "localhost";
    private $db_name = "techwaredb";
    private $username = "root";
    private $password = "";
    public $conn;

    public function conectar() {
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function buscarUsuario($usuario, $password) {
        try {
            $sql = "SELECT * FROM administrador WHERE Nombre = ? AND Contrasena = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$usuario, $password]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function agregarUsuario($nombre, $apellidos, $password, $rol) {
        try {
            $sql = "INSERT INTO administrador (Nombre, Apellido, Contrasena, Rol) 
                    VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$nombre, $apellidos, $password, $rol]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function usuarioExiste($usuario) {
        try {
            $sql = "SELECT id FROM administrador WHERE Nombre = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$usuario]);
            return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>
