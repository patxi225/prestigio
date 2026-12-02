// CONSULTAR PRODUCTOS (GET)

fetch("index.php?controller=producto&action=api")
    .then(response => response.json())
    .then(datos => {

        let tabla = document.getElementById("productos");

        datos.forEach(producto => {
            tabla.innerHTML += "<tr><td>" + producto.id + "</td><td>" + producto.nombre + "</td><td>" + producto.categoria_id + "</td><td>" + producto.descripcion + "</td><td>" + producto.precio + " &euro;</td></tr>";
        });

    });

// ENVIAR DATOS MEDIANTE POST

document.getElementById("formularioProducto").addEventListener("submit", function(event) {

    event.preventDefault();

    let nombre = document.getElementById("nombreProducto").value;
    let precio = document.getElementById("precioProducto").value;

    fetch("index.php?controller=producto&action=api", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            nombre: nombre,
            precio: precio
        })
    })
    .then(response => response.json())
    .then(datos => {
        console.log("Respuesta del servidor:", datos);
    });

});
