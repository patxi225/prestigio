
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

public static function actualizar($id, $nombre, $email, $telefono, $direccion, $fecha_nacimiento){
    global $conexion;

    $sql = "UPDATE usuarios
            SET nombre = :nombre,
                email = :email,
                telefono = :telefono,
                direccion = :direccion,
                fecha_nacimiento = :fecha_nacimiento
            WHERE id = :id";

    $consulta = $conexion->prepare($sql);

    return $consulta->execute([
        "nombre" => $nombre,
        "email" => $email,
        "telefono" => $telefono,
        "direccion" => $direccion,
        "fecha_nacimiento" => $fecha_nacimiento,
        "id" => $id
    ]);
}

// OBTENER LOS PEDIDOS DEL USUARIO
public static function obtenerPedidos($usuario_id)
{
    global $conexion;

    $sql = "SELECT *
            FROM pedidos
            WHERE usuario_id = :usuario_id
            ORDER BY fecha_pedido DESC";

    $consulta = $conexion->prepare($sql);
    $consulta->execute(["usuario_id" => $usuario_id]);

    return $consulta->fetchAll(PDO::FETCH_OBJ);
}

// OBTENER LOS PRODUCTOS DEL PEDIDO
public static function obtenerDetallesPedido($pedido_id)
{
    global $conexion;

    $sql = "SELECT *
            FROM pedido_detalle
            WHERE pedido_id = :pedido_id";

    $consulta = $conexion->prepare($sql);
    $consulta->execute(["pedido_id" => $pedido_id]);

    return $consulta->fetchAll(PDO::FETCH_OBJ);
}

// OBTENER TODOS LOS USUARIOS
public static function listarUsuarios()
{
    global $conexion;

    $sql = "SELECT id, nombre, email, telefono, direccion, fecha_nacimiento
            FROM usuarios";

    $consulta = $conexion->prepare($sql);
    $consulta->execute();

    return $consulta->fetchAll(PDO::FETCH_OBJ);
}
}
