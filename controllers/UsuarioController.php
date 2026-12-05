<?php

require_once __DIR__ . "/../models/UsuarioDAO.php";

class UsuarioController
{
    public function login()
    {
        $view = __DIR__ . "/../views/usuarios/login.php";
        include __DIR__ . "/../views/main.php";
    }


public function validarLogin(){
    $email = $_POST["email"];
    $password = $_POST["password"];

    $usuario = UsuarioDAO::login($email);

    if ($usuario && $password == $usuario->password) {

        session_regenerate_id(true);

        $_SESSION["usuario"] = $usuario;

        header("Location: index.php?controller=producto&action=home");
        exit;

    } else {

        echo "Email o contraseña incorrectos";
    }
}


public function registro()
{
    $view = __DIR__ . "/../views/usuarios/registro.php";
    include __DIR__ . "/../views/main.php";
}


public function registrar()
{
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
$password = $_POST["password"];
    $telefono = $_POST["telefono"];
    $direccion = $_POST["direccion"];
    $fecha_nacimiento = $_POST["fecha_nacimiento"];



    $resultado = UsuarioDAO::registrar(
        $nombre, $email, $password, $telefono, $direccion, $fecha_nacimiento
    );
    if ($resultado) {
        header("Location: index.php?controller=usuario&action=login");
        exit;
    }
}
public function perfil(){
    if (!isset($_SESSION["usuario"])) {
        header("Location: index.php?controller=usuario&action=login");
        exit;
    }

    $usuario = $_SESSION["usuario"];

    $pedidos = UsuarioDAO::obtenerPedidos($usuario->id);

    $view = __DIR__ . "/../views/usuarios/perfil.php";
    include __DIR__ . "/../views/main.php";
}
public function actualizarPerfil(){
    if (!isset($_SESSION["usuario"])) {
        header("Location: index.php?controller=usuario&action=login");
        exit;
    }

    $usuario = $_SESSION["usuario"];

    UsuarioDAO::actualizar(
        $usuario->id,
        $_POST["nombre"],
        $_POST["email"],
        $_POST["telefono"],
        $_POST["direccion"],
        $_POST["fecha_nacimiento"]
    );

    $_SESSION["usuario"] = UsuarioDAO::login($_POST["email"]);

    header("Location: index.php?controller=usuario&action=perfil");
    exit;
}

// destruir la sesion y volver a home
public function cerrarSesion(){
    session_destroy();
    header("Location: index.php?controller=producto&action=home");
    exit;
}

public function api(){
    header("Content-Type: application/json; charset=utf-8");
    $datos = json_decode(file_get_contents("php://input"), true);

    $email = $datos["email"];
    $password = $datos["password"];

    $usuario = UsuarioDAO::login($email);

    if ($usuario && $password == $usuario->password) {

        session_regenerate_id(true);

        $_SESSION["usuario"] = $usuario;

        echo json_encode([
            "mensaje" => "Login correcto",
            "rol" => $usuario->rol
        ]);

    } else {

        echo json_encode([
            "mensaje" => "Email o contraseña incorrectos"
        ]);

    }
}
public function apiAdmin(){
    header("Content-Type: application/json; charset=utf-8");

    // Comprobar que sea administrador
    if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]->rol != "admin") {
        echo json_encode(["mensaje" => "No autorizado"]);
        return;
    }

    // CONSULTAR PEDIDOS DE UN USUARIO
    if (isset($_GET["id"])) {

        $pedidos = UsuarioDAO::obtenerPedidos($_GET["id"]);

        echo json_encode($pedidos);

    } else {

        // CONSULTAR TODOS LOS USUARIOS
        $usuarios = UsuarioDAO::listarUsuarios();

        echo json_encode($usuarios);

    }
}
}


