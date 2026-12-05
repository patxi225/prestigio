<form class="formulario-usuario" action="index.php?controller=usuario&action=actualizarPerfil" method="POST">

    <h1>PERFIL DE USUARIO</h1>

    <label>Nombre</label>
    <input type="text" name="nombre" value="<?= $usuario->nombre ?>" required>
    <label>Email</label>
    <input type="email" name="email" value="<?= $usuario->email ?>" required>
    <label>Teléfono</label>
    <input type="text" name="telefono" value="<?= $usuario->telefono ?>">
    <label>Dirección</label>
    <input type="text" name="direccion" value="<?= $usuario->direccion ?>">
    <label>Día de nacimiento</label>
    <input type="date" name="fecha_nacimiento" value="<?= $usuario->fecha_nacimiento ?>">
    <button type="submit">GUARDAR CAMBIOS</button>

</form>
<!-- cerrar sesion -->
<div class="enlace-usuario">
    <a href="index.php?controller=usuario&action=cerrarSesion">
        CERRAR SESIÓN
    </a>
</div>

<div class="historial-pedidos">

    <h2>HISTORIAL DE PEDIDOS</h2>

    <?php if (count($pedidos) > 0): ?>

        <?php foreach ($pedidos as $pedido): ?>
            <div class="pedido">
                <p><strong>Pedido:</strong> #<?= $pedido->id ?></p>
                <p><strong>Fecha:</strong> <?= $pedido->fecha_pedido ?></p>

                <?php
                $detalles = UsuarioDAO::obtenerDetallesPedido($pedido->id);
                foreach ($detalles as $detalle):
                ?>
                    <p>
                        <?= $detalle->nombre_producto ?>
                        x<?= $detalle->cantidad ?>
                        - <?= $detalle->subtotal ?> €
                    </p>
                <?php endforeach; ?>
                <p><strong>Total:</strong> <?= $pedido->total ?> €</p>
            </div>

        <?php endforeach; ?>
    <?php else: ?>

        <p>no tienes pedidos.</p>

    <?php endif; ?>

</div>