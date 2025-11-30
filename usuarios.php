<?php

// Endpoint GET - usuarios.php (lista usuarios)
// GET http://localhost/API-main/usuarios.php

require_once "config.php";

$sql = "SELECT Nombre, Apellido, Rol FROM administrador";
$stmt = $db->conn->query($sql);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
