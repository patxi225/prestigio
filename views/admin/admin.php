
<div class="panel-admin">

    <div class="pestanas-admin">
        <button type="button" onclick="mostrarPestana('productos')">PRODUCTOS</button>
        <button type="button" onclick="mostrarPestana('pedidos')">PEDIDOS</button>
        <button type="button" onclick="mostrarPestana('usuarios')">USUARIOS</button>
    </div>

    <!-- PESTAÑA PRODUCTOS -->
    <div id="pestanaProductos">

        <h2>AÑADIR PRODUCTO</h2>

        <form id="formularioProducto">
            <input type="hidden" id="idProducto">

            <input type="text" id="nombreProducto" placeholder="Nombre del producto">
            <input type="text" id="descripcionProducto" placeholder="Descripción">
            <input type="number" id="precioProducto" placeholder="Precio" step="0.01">
            <input type="text" id="imagenProducto" placeholder="Ruta de la imagen">

            <select id="categoriaProducto">
                <option value="">Selecciona una categoría</option>
                <option value="1">Entrantes</option>
                <option value="2">Primeros</option>
                <option value="3">Segundos</option>
                <option value="4">Postres</option>
            </select>

            <button type="submit" id="botonProducto">Añadir producto</button>
        </form>

        <section>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Imagen</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="productos"></tbody>
            </table>
        </section>

    </div>

    <!-- PESTAÑA PEDIDOS -->
        <div id="pestanaPedidos" style="display: none;">

            <h2>GESTIÓN DE PEDIDOS</h2>

            <table>
                <thead>
                    <tr>
                        <th>Pedido</th>
                        <th>Usuario</th>
                        <th>Fecha</th>
                        <th>Productos</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($pedidos as $pedido): ?>
                        <tr>
                            <td>#<?= $pedido->id ?></td>
                            <td><?= $pedido->usuario_id ?></td>
                            <td><?= $pedido->fecha_pedido ?></td>
                            <td>
                                <?php
                                $detalles = UsuarioDAO::obtenerDetallesPedido($pedido->id);
                                foreach ($detalles as $detalle):
                                ?>
                                    <?= $detalle->nombre_producto ?> x<?= $detalle->cantidad ?><br>
                                <?php endforeach; ?>
                            </td>
                            <td><?= $pedido->total ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>

   <!-- PESTAÑA USUARIOS -->
    <div id="pestanaUsuarios" style="display: none;">
        <h2>GESTIÓN DE USUARIOS</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Acciones</th>
                </tr>
            </thead>



            <tbody id="usuarios"></tbody>
        </table>
        <div id="pedidosUsuario"></div>

    </div>
</div>

