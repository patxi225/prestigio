<!-- SUMAR NUMERO DE PRODUCTOS EN EL CARRITO -->
<?php
$cantidadCarrito = 0;
if (isset($_SESSION["carrito"])) {
    foreach ($_SESSION["carrito"] as $producto) {
        $cantidadCarrito += $producto["cantidad"];
    }
}?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PRESTIGIO</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/estilos.css?v32">


    

</head>

<body>
    <header class="header">



<div class="header-contenido">

    <a href="index.php?controller=producto&action=index" class="header-menu">
        <span>MENÚ</span>
        <img src="img/menu.svg" alt="menu">
    </a>

    <div class="header-logo">
        <a href="index.php?controller=producto&action=home">
            <img src="img/logo.svg" alt="lgo">
        </a>
    </div>

    <div class="header-iconos">

        <div class="header-carrito">
            <a href="index.php?controller=producto&action=verCarrito">
                <img src="img/carrito.svg" alt="carrito">
            </a>
            <?php if ($cantidadCarrito > 0) { ?>
                <span class="contador-carrito"><?= $cantidadCarrito ?></span>
            <?php } ?>
        </div>

        <div class="header-registro">
        <?php if (isset($_SESSION["usuario"])) { ?>

            <a href="index.php?controller=usuario&action=perfil">
                <img src="img/registro.svg" alt="">
            </a>

        <?php } else { ?>

            <a href="index.php?controller=usuario&action=login">
                <img src="img/registro.svg" alt="">
            </a>

        <?php } ?>
        </div>

    </div>

</div>

    </header>

    <main>
        <?php include_once $view; ?>
    </main>


    <footer class="footer">

        <div class="container">

            <div class="row">

                <div class="col-6 col-md-3">
                    <h3>RESTAURANTE</h3>
                    <a href="#">NUESTRA HISTORIA</a>
                    <a href="#">NUESTRA COCINA</a>
                    <div class="footer-admin">
                        <a href="index.php?controller=admin&action=index">ADMINISTRACIÓN</a>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <h3>EXPLORA</h3>
                    <a href="index.php?controller=producto&action=index">LA CARTA</a>
                    <a href="#">EL RESTAURANTE</a>
                    <a href="#">RESERVA</a>
                </div>

                <div class="col-6 col-md-3">
                    <h3>INFORMACIÓN</h3>
                    <a href="#">PRIVACIDAD</a>
                    <a href="#">AVISO LEGAL</a>
                    <a href="#">CONTACTO</a>
                </div>

                <div class="col-6 col-md-3">
                    <h3>SIGUENOS</h3>

                    <div class="redes-sociales">
                        <a href="#"><img src="img/instagram.svg" alt=""></a>
                        <a href="#"><img src="img/facebook.svg" alt=""></a>
                        <a href="#"><img src="img/youtube.svg" alt=""></a>
                        <a href="#"><img src="img/tiktok.svg" alt=""></a>
                    </div>

                    <div class="direccion-footer">
                        CALLE MAYOR, 113
                    </div>
                </div>

            </div>

        </div>

    </footer>
<script src="/prestigio/js/carrusel.js"></script>
<script src="/prestigio/js/ofertas.js"></script>

<?php if (isset($_GET["controller"]) && $_GET["controller"] == "admin") { ?>
    <script src="/prestigio/js/api.js?v9"></script>
<?php } ?>

</body>
</html>