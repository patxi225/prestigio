




<?php

require_once __DIR__ . "/../config/dataBase.php";

class ProductoDAO
{
public static function getAll()
{
    global $conexion;

    $sql = "SELECT
                productos.id,
                productos.categoria_id,
                productos.nombre,
                productos.descripcion,
                productos.precio,
                productos.imagen,
                categorias.nombre AS categoria
            FROM productos
            INNER JOIN categorias
                ON productos.categoria_id = categorias.id
            WHERE productos.activo = 1
            ORDER BY productos.id";

    $consulta = $conexion->query($sql);

    return $consulta->fetchAll(PDO::FETCH_OBJ);
}

    public static function getById($id)
    {
        global $conexion;

        $sql = "SELECT *
                FROM productos
                WHERE id = :id";

        $consulta = $conexion->prepare($sql);
        $consulta->execute(["id" => $id]);

        return $consulta->fetchObject();
    }

    public static function getIngredientes($id)
    {
        global $conexion;

        $sql = "SELECT
                    ingredientes.id,
                    ingredientes.nombre,
                    ingredientes.precio_extra
                FROM producto_ingrediente
                INNER JOIN ingredientes
                    ON producto_ingrediente.ingrediente_id = ingredientes.id
                WHERE producto_ingrediente.producto_id = :id
                AND ingredientes.activo = 1";

        $consulta = $conexion->prepare($sql);
        $consulta->execute(["id" => $id]);

        return $consulta->fetchAll(PDO::FETCH_OBJ);
    }

    // OBTENER TODOS LOS PRODUCTOS PARA LA API
    public static function getAllJson()
{
    global $conexion;

    $sql = "SELECT * FROM productos";

    $consulta = $conexion->query($sql);

    return $consulta->fetchAll(PDO::FETCH_OBJ);
}

// INSERTAR UN PRODUCTO
public static function insertar($nombre, $descripcion, $precio, $imagen, $categoria)
{
    global $conexion;

    $sql = "INSERT INTO productos (nombre, descripcion, precio, imagen, categoria_id, activo)
            VALUES (:nombre, :descripcion, :precio, :imagen, :categoria, 1)";

    $consulta = $conexion->prepare($sql);

    return $consulta->execute([
        "nombre" => $nombre,
        "descripcion" => $descripcion,
        "precio" => $precio,
        "imagen" => $imagen,
        "categoria" => $categoria
    ]);
}

// ELIMINAR UN PRODUCTO
public static function eliminar($id)
{
    global $conexion;

    $sql = "DELETE FROM productos WHERE id = :id";

    $consulta = $conexion->prepare($sql);

    return $consulta->execute(["id" => $id]);
}
// ACTUALIZAR UN PRODUCTO
public static function actualizar($id, $nombre, $descripcion, $precio, $imagen, $categoria)
{
    global $conexion;

    $sql = "UPDATE productos
            SET nombre = :nombre,
                descripcion = :descripcion,
                precio = :precio,
                imagen = :imagen,
                categoria_id = :categoria
            WHERE id = :id";

    $consulta = $conexion->prepare($sql);

    return $consulta->execute([
        "id" => $id,
        "nombre" => $nombre,
        "descripcion" => $descripcion,
        "precio" => $precio,
        "imagen" => $imagen,
        "categoria" => $categoria
    ]);
}

}

