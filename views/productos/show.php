
<div class="detalle-producto">

    <h1>DETALLES PRODUCTO</h1>

    <div class="row align-items-center">

        <!-- IMAGEN Y PRECIO -->
<div class="col-12 col-md-3 d-flex flex-column align-items-center">
            <img src="img/<?php echo $producto->imagen; ?>" alt="<?php echo $producto->nombre; ?>">

            <p class="precio-detalle">
                <?php echo $producto->precio; ?> €
            </p>

        </div>

        <!-- NOMBRE Y DESCRIPCION -->
        <div class="col-12 col-md-4">

            <h2><?php echo $producto->nombre; ?></h2>

            <p><?php echo $producto->descripcion; ?></p>

        </div>

        <!-- INGREDIENTES -->
        <div class="col-12 col-md-5">

            <form action="index.php?controller=producto&action=añadirCarrito" method="POST">

                <input type="hidden" name="id" value="<?php echo (int) $producto->id; ?>">

                <h3>INGREDIENTES EXTRA</h3>

                <?php foreach ($ingredientes as $ingrediente) { ?>

                    <div>
                        <label>
                            <input type="checkbox" name="ingredientes[]" value="<?php echo $ingrediente->id; ?>">

                            <?php echo $ingrediente->nombre; ?>

                                <span class="precio-extra">
                                    +<?php echo $ingrediente->precio_extra; ?> €
                                </span>                        </label>
                    </div>

                <?php } ?>

                <button type="submit">AÑADIR AL CARRITO</button>

            </form>

        </div>

    </div>

    <p class="volver-carta">
        <a href="index.php">Seguir explorando la carta</a>
    </p>

</div>
