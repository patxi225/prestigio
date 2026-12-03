<?php

class AdminController
{
    public function index()
    {
        if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]->rol != "admin") {
            header("Location: index.php");
            exit;
        }

        $view = __DIR__ . "/../views/admin/admin.php";
        include __DIR__ . "/../views/main.php";
    }
}