






<div class="pagina-carrito">


<h1>TU CARRITO</h1>

<?php if (empty($productos)) { ?>
    <p>no has añamido nada</p>
<?php } else { ?>

    <div class="container-fluid productos">

        <?php

        foreach ($productos as $producto) {

    $subtotal = $producto->subtotal;
        ?>
            <div class="row producto">
                <div class="col-3">
                    <img src="img/<?php echo $producto->imagen; ?>"
                         alt="<?php echo $producto->nombre; ?>">
                </div>
                <div class="col-4">


                    <h2><?php echo $producto->nombre; ?></h2>
                    <?php if (!empty($producto->ingredientesSeleccionados)) { ?>
                        <p>Ingredientes extra:</p>
                        <?php foreach ($producto->ingredientesSeleccionados as $ingrediente) { ?>

                            <p>
                                <?php echo $ingrediente->nombre; ?>
                                +<?php echo $ingrediente->precio_extra; ?> €
                            </p>

                        <?php } ?>

                        <p>
                            Precio de los extras:
                            <?php echo $producto->precioIngredientes; ?>
                        </p>

                    <?php } ?>

                    <p>
                        Precio del plato:
                        <?php echo $producto->precioUnidad; ?> €
                </div>

                <div class="col-2">

                    <form action="index.php?controller=producto&action=actualizarCantidad" method="POST">

                        <input type="hidden" name="id" value="<?php echo $producto->id; ?>">

                        <?php foreach ($producto->ingredientes as $idIngrediente) { ?>
                            <input type="hidden" name="ingredientes[]" value="<?php echo $idIngrediente; ?>">

                        <?php } ?>

                        <button type="submit" name="accion" value="menos">−</button>
                        <span><?php echo $producto->cantidad; ?></span>
                        <button type="submit" name="accion" value="mas">+</button>



                    </form>


                </div>


                <div class="col-2">

                    <div class="botones-producto">

                        <a href="index.php?controller=producto&action=show&id=<?php echo $producto->id; ?>"
                        class="botondecarrito">
                            DETALLES
                        </a>

                        <form action="index.php?controller=producto&action=eliminarDelCarrito" method="POST">

                            <input type="hidden" name="id" value="<?php echo $producto->id; ?>">

                            <?php foreach ($producto->ingredientes as $idIngrediente) { ?>
                                <input type="hidden" name="ingredientes[]" value="<?php echo $idIngrediente; ?>">
                            <?php } ?>

                            <button type="submit" class="botondecarrito">ELIMINAR</button>

                        </form>

                    </div>

                </div>

                <div class="col-1">

                    <p>
                        <?php echo $subtotal; ?> €
                    </p>

                </div>

            </div>

        <?php } ?>

    </div>

        <h2 class="oferta-carrito">Subtotal: <?php echo number_format($total, 2); ?> €</h2>

        <?php if ($descuento3x2 > 0) { ?>
    <h3 class="oferta-carrito">Descuento 3x2: -<?php echo number_format($descuento3x2, 2); ?> €</h3>
        <?php } ?>

        <?php if ($descuento > 0) { ?>
            <h3 class="oferta-carrito">Descuento del 5%: -<?php echo number_format($descuento, 2); ?> €</h3>
        <?php } ?>
        <h2 class="precio-grande">
            Total: <?php echo number_format($totalFinal, 2); ?> €
        </h2> 
        
        

  <form action="index.php?controller=producto&action=finalizarCompra" method="POST">
        <button type="submit" class="finalizar-carrito">
            FINALIZAR COMPRA
        </button>
    </form>

    <a href="index.php?controller=producto&action=index" class="seguir-comprando">
    Seguir explorando la carta</a>

<?php } ?>

</div>