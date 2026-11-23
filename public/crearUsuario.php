<?php

require_once __DIR__ . "/../config/dataBase.php";

$nombre = "Usuario Prueba";
$email = "prueba@gmail.com";
$password = password_hash("123456", PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, email, password)
        VALUES (:nombre, :email, :password)";

$consulta = $conexion->prepare($sql);

$consulta->execute([
    "nombre" => $nombre,
    "email" => $email,
    "password" => $password
]);

echo "Usuario creado correctamente";