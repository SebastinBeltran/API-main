<?php
// Endpoint POST - register.php
require_once "config.php";

$input = json_decode(file_get_contents("php://input"), true);

$nombre    = $input["nombre"] ?? "";
$apellidos = $input["apellidos"] ?? "";
$clave     = $input["pass"] ?? "";
$rol       = $input["rol"] ?? "";

if ($nombre === "" || $clave === "") {
    echo json_encode(["error" => "Nombre y contraseña son obligatorios"]);
    exit;
}
if ($db->usuarioExiste($nombre)) {
    echo json_encode(["error" => "El usuario ya existe"]);
    exit;
}
$ok = $db->agregarUsuario($nombre, $apellidos, $clave, $rol);
if ($ok) {
    echo json_encode(["success" => true, "mensaje" => "Usuario registrado.."]);
} else {
    echo json_encode(["success" => false, "mensaje" => "Error al registrar usuario.."]);
}
