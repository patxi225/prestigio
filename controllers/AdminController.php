
<?php

require_once __DIR__ . "/../models/PedidoDAO.php";
require_once __DIR__ . "/../models/UsuarioDAO.php";

class AdminController{
    public function index()
    {
        if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]->rol != "admin") {
            header("Location: index.php");
            exit;
        }

        $pedidos = PedidoDAO::obtenerPedidos();
        $view = __DIR__ . "/../views/admin/admin.php";
        include __DIR__ . "/../views/main.php";
    }
}
