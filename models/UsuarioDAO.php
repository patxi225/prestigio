
<?php

require_once __DIR__ . "/../config/dataBase.php";

class UsuarioDAO
{
    public static function login($email)
    {
        global $conexion;
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $consulta = $conexion->prepare($sql);
        $consulta->execute(["email" => $email]);



        return $consulta->fetch(PDO::FETCH_OBJ);


    }

    public static function registrar($nombre, $email, $password, $telefono, $direccion, $fecha_nacimiento)
{
    global $conexion;

    $sql = "INSERT INTO usuarios (nombre, email, password, telefono, direccion, fecha_nacimiento)
            VALUES (:nombre, :email, :password, :telefono, :direccion, :fecha_nacimiento)";

    $consulta = $conexion->prepare($sql);

    return $consulta->execute([
        "nombre" => $nombre,
        "email" => $email,
        "password" => $password,
        "telefono" => $telefono,
        "direccion" => $direccion,
        "fecha_nacimiento" => $fecha_nacimiento
    ]);
}
}
