<div class="panel-admin">

<h2>AÑADIR PRODUCTO</h2>

<form id="formularioProducto">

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

    <button type="submit">Añadir producto</button>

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
        <tbody id="productos">
        </tbody>
    </table>
</section>
<script src="/prestigio/js/api.js"></script>

</div>