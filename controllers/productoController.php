
<?php

include_once __DIR__ . "/../models/ProductoDAO.php";
include_once __DIR__ . "/../models/Producto.php";
include_once __DIR__ . "/../models/PedidoDAO.php";
include_once __DIR__ . "/../models/OfertaDAO.php";

class ProductoController{


    // muestra la pagina home
        public function home()
        {
            $view = __DIR__ . "/../views/productos/home.php";

            include_once __DIR__ . "/../views/main.php";
        }


        // comprueba que el carrito exista en la sesion
public function normalizarCarrito(){
    if (!isset($_SESSION["carrito"])) {
        $_SESSION["carrito"] = [];
    }
}

// obtiene todos los productos y los muestra en la carta, tambien hace que el menu de categorias funcione
public function index(){
    $productos = ProductoDAO::getAll();

    if (isset($_GET["categoria"])) {
        $categoria = $_GET["categoria"];

        $productos = array_filter($productos, function($producto) use ($categoria) {
            return $producto->categoria_id == $categoria;
        });
    }

    $categorias = [1 => "ENTRANTES", 2 => "PRIMEROS", 3 => "SEGUNDOS", 4 => "POSTRES" ];

    $view = __DIR__ . "/../views/productos/listado.php";
    include_once __DIR__ . "/../views/main.php";
}

// Gestiona las peticiones GET y POST de la API


public function api(){

    $metodo = $_SERVER["REQUEST_METHOD"];

    // CONSULTAR PRODUCTOS (GET)
    if ($metodo == "GET") {

        $productos = ProductoDAO::getAllJson();
        echo json_encode($productos);

    }

    // AÑADIR PRODUCTO (POST)
    else if ($metodo == "POST") {

        $datos = json_decode(file_get_contents("php://input"), true);

        if (
            isset($datos["nombre"]) &&
            isset($datos["descripcion"]) &&
            isset($datos["precio"]) &&
            isset($datos["imagen"]) &&
            isset($datos["categoria_id"]) &&
            $datos["nombre"] != "" &&
            is_numeric($datos["precio"]) &&
            $datos["precio"] > 0 &&
            is_numeric($datos["categoria_id"])
        ) {

            $insertado = ProductoDAO::insertar(
                $datos["nombre"],
                $datos["descripcion"],
                $datos["precio"],
                $datos["imagen"],
                $datos["categoria_id"]
            );

            if ($insertado) {
                echo json_encode([
                    "mensaje" => "Producto guardado"
                ]);
            }

        } else {

            echo json_encode([
                "mensaje" => "error, los datos no son validos"
            ]);

        }

    }

    // ELIMINAR PRODUCT0
    else if ($metodo == "DELETE") {

        $datos = json_decode(file_get_contents("php://input"), true);

        if (isset($datos["id"]) && is_numeric($datos["id"]) && $datos["id"] > 0) {

            $eliminado = ProductoDAO::eliminar($datos["id"]);

            if ($eliminado) {
                echo json_encode([
                    "mensaje" => "Producto eliminado correctamente"
                ]);
            }

        } else {

            echo json_encode([
                "mensaje" => "ID no válido"
            ]);

        }

    }


// ACTUALIZAR PRODUCTO (PUT)
else if ($metodo == "PUT") {

    $datos = json_decode(file_get_contents("php://input"), true);

    if (
        isset($datos["id"]) &&
        isset($datos["nombre"]) &&
        isset($datos["descripcion"]) &&
        isset($datos["precio"]) &&
        isset($datos["imagen"]) &&
        isset($datos["categoria_id"]) &&
        $datos["id"] > 0 &&
        $datos["nombre"] != "" &&
        is_numeric($datos["precio"]) &&
        $datos["precio"] > 0 &&
        is_numeric($datos["categoria_id"])
    ) {

        $actualizado = ProductoDAO::actualizar(
            $datos["id"],
            $datos["nombre"],
            $datos["descripcion"],
            $datos["precio"],
            $datos["imagen"],
            $datos["categoria_id"]
        );

        if ($actualizado) {
            echo json_encode([
                "mensaje" => "Producto actualizado"
            ]);
        }

    } else {

        echo json_encode([
            "mensaje" => "Datos no válidos"
        ]);

    }

}


}






    // añade un producto al carrito o aumenta su cantidad.
public function añadirCarrito()
{
    $this->normalizarCarrito();

    $id = $_POST["id"];

    $ingredientes = [];

    if (isset($_POST["ingredientes"])) {
        $ingredientes = $_POST["ingredientes"];
    }

    // comprobar si el producto ya existe
    $claveNormal = $id . "_";

    if (!empty($ingredientes) && isset($_SESSION["carrito"][$claveNormal])) {
        unset($_SESSION["carrito"][$claveNormal]);
    }

    $clave = $id . "_" . implode("-", $ingredientes);

    if (isset($_SESSION["carrito"][$clave])) {

        $_SESSION["carrito"][$clave]["cantidad"]++;

    } else {

        $_SESSION["carrito"][$clave] = [
            "id" => $id,
            "cantidad" => 1,
            "ingredientes" => $ingredientes
        ];

    }

header("Location: " . $_SERVER["HTTP_REFERER"]);
exit;
}


// muestra los productos del carrito
// tambien calcula los descuentos de las ofertas
public function verCarrito(){
    $this->normalizarCarrito();

    $productos = [];
    $total = 0;

    foreach ($_SESSION["carrito"] as $item) {

        $producto = ProductoDAO::getById($item["id"]);

        if ($producto) {

            $producto->cantidad = $item["cantidad"];
            $producto->ingredientes = $item["ingredientes"];

            $producto->precioIngredientes = 0;
            $producto->ingredientesSeleccionados = [];

            foreach ($item["ingredientes"] as $id) {

                global $conexion;

                $consulta = $conexion->prepare(
                    "SELECT * FROM ingredientes WHERE id = :id"
                );

                $consulta->execute(["id" => $id]);

                $ingrediente = $consulta->fetchObject();

                if ($ingrediente) {
                    $producto->precioIngredientes += $ingrediente->precio_extra;
                    $producto->ingredientesSeleccionados[] = $ingrediente;
                }
            }

            $producto->precioUnidad = $producto->precio + $producto->precioIngredientes;
            $producto->subtotal = $producto->precioUnidad * $producto->cantidad;

            $total += $producto->subtotal;

            $productos[] = $producto;
        }
    
    
    
    
        }




// OFERTA 3X2
$oferta3x2 = OfertaDAO::oferta3x2();
$preciosPostres = [];

if ($oferta3x2) {
    foreach ($productos as $producto) {
        if ($producto->categoria_id == 4) {
            for ($i = 0; $i < $producto->cantidad; $i++) {
                $preciosPostres[] = $producto->precioUnidad;
            }
        }
    }
}

$descuento3x2 = 0;

if ($oferta3x2) {

    sort($preciosPostres);

    $cantidadGratis = floor(count($preciosPostres) / 3);

    for ($i = 0; $i < $cantidadGratis; $i++) {
        $descuento3x2 += $preciosPostres[$i];
    }
}


// OFERTA DEL 5%
$totalCon3x2 = $total - $descuento3x2;

$oferta = OfertaDAO::oferta100();

$descuento = 0;

if ($oferta && $totalCon3x2 > $oferta->compra_minima) {
    $descuento = round($totalCon3x2 * ($oferta->valor / 100), 2);
}

$totalFinal = $totalCon3x2 - $descuento;


    $view = __DIR__ . "/../views/productos/carrito.php";
    include __DIR__ . "/../views/main.php";
}


public function actualizarCantidad()
{
    $this->normalizarCarrito();
    $id = $_POST["id"];
    $accion = $_POST["accion"];



    $ingredientes = $_POST["ingredientes"] ?? [];
    $clave = $id . "_" . implode("-", $ingredientes);

    if (isset($_SESSION["carrito"][$clave])) {

        if ($accion == "mas") {
            $_SESSION["carrito"][$clave]["cantidad"]++;
        } else if ($accion == "menos") {

            if ($_SESSION["carrito"][$clave]["cantidad"] > 1) {
                $_SESSION["carrito"][$clave]["cantidad"]--;
            }
        }
    }

    header("Location: index.php?controller=producto&action=verCarrito");
    exit;
}

    public function eliminarDelCarrito()
    {
        $this->normalizarCarrito();

        $id = $_POST["id"];

        $ingredientes = [];

        if (isset($_POST["ingredientes"])) {
            $ingredientes = $_POST["ingredientes"];
        }

        $clave = $id . "_" . implode("-", $ingredientes);

        if (isset($_SESSION["carrito"][$clave])) {
            unset($_SESSION["carrito"][$clave]);
        }

        header("Location: index.php?controller=producto&action=verCarrito");
        exit;
    }

    public function show()
    {
        $id = $_GET["id"];

        $producto = ProductoDAO::getById($id);

        if ($producto) {
            $ingredientes = ProductoDAO::getIngredientes($id);
            $view = __DIR__ . "/../views/productos/show.php";
            include __DIR__ . "/../views/main.php";

        } else {


            echo "no se ha encontraddo ";

        }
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
        echo "error al crear el pedido";
    }
}


public function pedidoConfirmado(){
    $pedidoId = $_SESSION["ultimoPedido"];
    $view = __DIR__ . "/../views/productos/pedidoConfirmado.php";
    include __DIR__ . "/../views/main.php";
}

}
