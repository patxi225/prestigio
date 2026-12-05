





<?php

include_once __DIR__ . "/../config/dataBase.php";
include_once __DIR__ . "/ProductoDAO.php";



class PedidoDAO
{
    public static function crearPedido($usuarioId, $carrito)
    {
        global $conexion;
        $total = 0;
        $productosPedido = [];
        foreach ($carrito as $item) {
            $producto = ProductoDAO::getById($item["id"]);
            $precio = $producto->precio;
            $ingredientesPedido = [];

            foreach ($item["ingredientes"] as $id) {
                $consulta = $conexion->prepare(
                    "SELECT * FROM ingredientes WHERE id = :id"
                );
                $consulta->execute(["id" => $id]);
                $ingrediente = $consulta->fetchObject();

                $precio += $ingrediente->precio_extra;
                $ingredientesPedido[] = $ingrediente;
            }

            $total += $precio * $item["cantidad"];

            $productosPedido[] = [
                "producto" => $producto,
                "precio" => $precio,
                "cantidad" => $item["cantidad"],
                "ingredientes" => $ingredientesPedido
            ];
        }

        // para guardar el pedido

        $sql = "INSERT INTO pedidos (usuario_id, subtotal, total)
                VALUES (:usuario, :subtotal, :total)";

        $consulta = $conexion->prepare($sql);

        $consulta->execute([
            "usuario" => $usuarioId,
            "subtotal" => $total,
            "total" => $total
        ]);

        $pedidoId = $conexion->lastInsertId();
        // Guardar los productos

        foreach ($productosPedido as $item) {

            $producto = $item["producto"];
            $precio = $item["precio"];

            $sql = "INSERT INTO pedido_detalle
                    (pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal)
                    VALUES (:pedido, :producto, :nombre, :precio, :cantidad, :subtotal)";

            $consulta = $conexion->prepare($sql);

            $consulta->execute([
                "pedido" => $pedidoId,
                "producto" => $producto->id,
                "nombre" => $producto->nombre,
                "precio" => $precio,
                "cantidad" => $item["cantidad"],
                "subtotal" => $precio * $item["cantidad"]
            ]);

            $detalleId = $conexion->lastInsertId();

            // guardar lo singredientes

            foreach ($item["ingredientes"] as $ingrediente) {

                $sql = "INSERT INTO pedido_detalle_ingrediente
                        (pedido_detalle_id, ingrediente_id, nombre_ingrediente, precio_extra, accion)
                        VALUES (:detalle, :ingrediente, :nombre, :precio, 'añadido')";

                $consulta = $conexion->prepare($sql);

                $consulta->execute([
                    "detalle" => $detalleId,
                    "ingrediente" => $ingrediente->id,
                    "nombre" => $ingrediente->nombre,
                    "precio" => $ingrediente->precio_extra
                ]);
            }
        }

        return $pedidoId;
    }


public static function obtenerPedidos(){
    global $conexion;
    $sql = "SELECT * FROM pedidos ORDER BY fecha_pedido DESC";
    $consulta = $conexion->query($sql);
    return $consulta->fetchAll(PDO::FETCH_OBJ);
}



}
