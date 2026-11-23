




<?php



include_once __DIR__ . "/../models/ProductoDAO.php";
include_once __DIR__ . "/../models/Producto.php";
include_once __DIR__ . "/../models/PedidoDAO.php";

class PedidoDAO
{
    public static function crearPedido($usuarioId, $carrito)
    {
        global $conexion;
        $total = 0;
        foreach ($carrito as $item) {
            $producto = ProductoDAO::getById($item["id"]);
            $precio = $producto->precio;

            foreach ($item["ingredientes"] as $id) {
                $consulta = $conexion->prepare(
                    "SELECT precio_extra FROM ingredientes WHERE id = :id"
                );
                $consulta->execute(["id" => $id]);
                $ingrediente = $consulta->fetchObject();

                $precio += $ingrediente->precio_extra;
            }

            $total += $precio * $item["cantidad"];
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

        foreach ($carrito as $item) {

            $producto = ProductoDAO::getById($item["id"]);
            $precio = $producto->precio;

            $sql = "INSERT INTO pedido_detalle
                    (pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal)
                    VALUES (:pedido, :producto, :nombre, :precio, :cantidad, :subtotal)";

            foreach ($item["ingredientes"] as $id) {

                $consulta = $conexion->prepare(
                    "SELECT precio_extra FROM ingredientes WHERE id = :id"
                );

                $consulta->execute(["id" => $id]);
                $ingrediente = $consulta->fetchObject();

                $precio += $ingrediente->precio_extra;
            }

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

            // GUARDAR LOS INGREDIENTES

            foreach ($item["ingredientes"] as $id) {

                $consulta = $conexion->prepare(
                    "SELECT * FROM ingredientes WHERE id = :id"
                );

                $consulta->execute(["id" => $id]);
                $ingrediente = $consulta->fetchObject();

                $sql = "INSERT INTO pedido_detalle_ingrediente
                        (pedido_detalle_id, ingrediente_id, nombre_ingrediente, precio_extra, accion)
                        VALUES (:detalle, :ingrediente, :nombre, :precio, 'añadir')";

                $consulta = $conexion->prepare($sql);

                $consulta->execute(["detalle" => $detalleId,"ingrediente" => $ingrediente->id, "nombre" => $ingrediente->nombre, "precio" => $ingrediente->precio_extra]);
            }
        }
        return $pedidoId;
    }


public function finalizarCompra()
{
    // si el usario inica la sesion
    if (!isset($_SESSION["usuario"])) {
        header("Location: index.php?controller=usuario&action=login");
        exit;
    }

    $this->normalizarCarrito();

    // comprovar que no este vacio
    if (empty($_SESSION["carrito"])) {
        header("Location: index.php?controller=producto&action=verCarrito");
        exit;
    }

    $usuarioId = $_SESSION["usuario"]->id;

    // guarda el pedido
    $pedidoId = PedidoDAO::crearPedido($usuarioId, $_SESSION["carrito"]);

    if ($pedidoId) {

        $_SESSION["ultimoPedido"] = $pedidoId;

        // vaciarlo
        $_SESSION["carrito"] = [];

        header("Location: index.php?controller=producto&action=pedidoConfirmado");
        exit;
    } else {
        echo "No se ha podido realizar el pedido.";
    }
}

public function pedidoConfirmado()
{
    $pedidoId = $_SESSION["ultimoPedido"];
    $view = __DIR__ . "/../views/productos/pedidoConfirmado.php";
    include __DIR__ . "/../views/main.php";
}

}
