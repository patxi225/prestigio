<?php

require_once __DIR__ . "/../models/UsuarioDAO.php";

class UsuarioController
{
    public function login()
    {
        $view = __DIR__ . "/../views/usuarios/login.php";
        include __DIR__ . "/../views/main.php";
    }

    public function validarLogin()
{
    $email = $_POST["email"];
    $password = $_POST["password"];

    $usuario = UsuarioDAO::login($email);

if ($usuario && $password == $usuario->password) {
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
public function perfil()
{
    if (!isset($_SESSION["usuario"])) {
        header("Location: index.php?controller=usuario&action=login");
        exit;
    }

    $usuario = $_SESSION["usuario"];

    $view = __DIR__ . "/../views/usuarios/perfil.php";
    include __DIR__ . "/../views/main.php";
}
}


