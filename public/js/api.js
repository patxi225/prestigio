
 // CONSULTAR PRODUCTOS (GET)

function cargarProductos() {

fetch("index.php?controller=producto&action=api")
       .then(response => response.json())
        .then(datos => {

            let tabla = document.getElementById("productos");
            console.log("Productos recibidos:", datos);

            tabla.innerHTML = "";

            datos.forEach(producto => {

                tabla.innerHTML +=
                    "<tr>" +
                    "<td>" + producto.id + "</td>" +
                    "<td>" + producto.nombre + "</td>" +
                    "<td>" + producto.categoria_id + "</td>" +
                    "<td>" + producto.descripcion + "</td>" +
                    "<td>" + producto.precio + " &euro;</td>" +
                    "<td>" + producto.imagen + "</td>" +
                    "<td><button onclick='eliminarProducto(" + producto.id + ")'>Eliminar</button></td>" +
                    "</tr>";

            });

        });

}

// Cargar productos al entrar en el panel
cargarProductos();


// AÑADIR PRODUCTO (POST)

document.getElementById("formularioProducto").addEventListener("submit", function(event) {

    event.preventDefault();

    let nombre = document.getElementById("nombreProducto").value;
    let descripcion = document.getElementById("descripcionProducto").value;
    let precio = document.getElementById("precioProducto").value;
    let imagen = document.getElementById("imagenProducto").value;
    let categoria = document.getElementById("categoriaProducto").value;

    fetch("index.php?controller=producto&action=api", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            nombre: nombre,
            descripcion: descripcion,
            precio: precio,
            imagen: imagen,
            categoria_id: categoria
        })
    })
    .then(response => response.json())
    .then(datos => {

        console.log("Respuesta del servidor:", datos);

        if (datos.mensaje == "Producto guardado") {

            document.getElementById("formularioProducto").reset();

            cargarProductos();

        }

    });

});


// ELIMINAR PRODUCTO

function eliminarProducto(id) {

    if (confirm("¿Seguro que quieres eliminar este producto?")) {

        fetch("index.php?controller=producto&action=api", {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                id: id
            })
        })
        .then(response => response.json())
        .then(datos => {

            console.log("Respuesta del servidor:", datos);

            if (datos.mensaje == "Producto eliminado correctamente") {
                cargarProductos();
            }

        });

    }

}
