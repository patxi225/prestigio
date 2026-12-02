<h1>Admin Panel</h1>

<h2>Añadir producto de prueba</h2>

<form id="formularioProducto">

    <input type="text" id="nombreProducto" placeholder="Nombre del producto">

    <input type="number" id="precioProducto" placeholder="Precio">

    <button type="submit">Enviar datos</button>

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
            </tr>
        </thead>
        <tbody id="productos">
        </tbody>
    </table>

</section>

<script src="/prestigio/js/api.js"></script>