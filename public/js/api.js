
// CONSULTAR PRODUCTOS (GET)

function cargarProductos() {

    fetch("index.php?controller=producto&action=api")
        .then(response => response.json())
        .then(datos => {

            let tabla = document.getElementById("productos");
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
                    "<td>" +
                    "<button onclick='editarProducto(" + producto.id + ")'>Editar</button> " +
                    "<button onclick='eliminarProducto(" + producto.id + ")'>Eliminar</button>" +
                    "</td>" +
                    "</tr>";

            });

        });

}

// CARGAR PRODUCTOS AL ENTRAR

cargarProductos();


// AÑADIR O EDITAR PRODUCTO

document.getElementById("formularioProducto").addEventListener("submit", function(event) {

    event.preventDefault();

    let id = document.getElementById("idProducto").value;
    let nombre = document.getElementById("nombreProducto").value;
    let descripcion = document.getElementById("descripcionProducto").value;
    let precio = document.getElementById("precioProducto").value;
    let imagen = document.getElementById("imagenProducto").value;
    let categoria = document.getElementById("categoriaProducto").value;

    let metodo = "POST";

    if (id != "") {
        metodo = "PUT";
    }

    fetch("index.php?controller=producto&action=api", {
        method: metodo,
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            id: id,
            nombre: nombre,
            descripcion: descripcion,
            precio: precio,
            imagen: imagen,
            categoria_id: categoria
        })
    })
    .then(response => response.json())
    .then(datos => {

        if (datos.mensaje == "Producto guardado" || datos.mensaje == "Producto actualizado") {

            document.getElementById("formularioProducto").reset();
            document.getElementById("idProducto").value = "";
            document.getElementById("botonProducto").textContent = "Añadir producto";

            cargarProductos();

        }

    });

});


// EDITAR PRODUCTO

function editarProducto(id) {

    fetch("index.php?controller=producto&action=api")
        .then(response => response.json())
        .then(datos => {

            let producto = datos.find(p => p.id == id);

            document.getElementById("idProducto").value = producto.id;
            document.getElementById("nombreProducto").value = producto.nombre;
            document.getElementById("descripcionProducto").value = producto.descripcion;
            document.getElementById("precioProducto").value = producto.precio;
            document.getElementById("imagenProducto").value = producto.imagen;
            document.getElementById("categoriaProducto").value = producto.categoria_id;

            document.getElementById("botonProducto").textContent = "Guardar cambios";

        });

}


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

            if (datos.mensaje == "Producto eliminado correctamente") {
                cargarProductos();
            }

        });

    }
}



// CAMBIAR ENTRE PESTAÑAS

function mostrarPestana(pestana) {

    document.getElementById("pestanaProductos").style.display = "none";
    document.getElementById("pestanaPedidos").style.display = "none";
    document.getElementById("pestanaUsuarios").style.display = "none";

    document.getElementById("pestana" + pestana.charAt(0).toUpperCase() + pestana.slice(1)).style.display = "block";

    if (pestana == "usuarios") {
        cargarUsuarios();
    }

}
// CONSULTAR USUARIOS

function cargarUsuarios() {

    console.log("1. Entrando en cargarUsuarios");

    fetch("index.php?controller=usuario&action=apiAdmin")
        .then(response => {
            console.log("2. Respuesta del servidor:", response.status);
            return response.json();
        })
        .then(datos => {

            console.log("3. Usuarios recibidos:", datos);

            let tabla = document.getElementById("usuarios");

            console.log("4. Tabla encontrada:", tabla);

            tabla.innerHTML = "";

            datos.forEach(usuario => {

                tabla.innerHTML +=
                    "<tr>" +
                    "<td>" + usuario.id + "</td>" +
                    "<td>" + usuario.nombre + "</td>" +
                    "<td>" + usuario.email + "</td>" +
                    "<td>" + usuario.telefono + "</td>" +
                    "<td>" + usuario.direccion + "</td>" +
                    "<td><button onclick='verPedidosUsuario(" + usuario.id + ")'>Ver pedidos</button></td>" +
                    "</tr>";

            });

        });

}


// CONSULTAR PEDIDOS DE UN USUARIO

function verPedidosUsuario(id) {

    console.log("Has pulsado Ver pedidos. ID:", id);

    fetch("index.php?controller=usuario&action=apiAdmin&id=" + id)
        .then(response => response.json())
        .then(datos => {

            console.log("Pedidos recibidos:", datos);

            let resultado = document.getElementById("pedidosUsuario");


            console.log("Contenedor encontrado:", resultado);

            resultado.innerHTML = "<h3>HISTORIAL DE PEDIDOS</h3>";

            if (datos.length == 0) {
                resultado.innerHTML += "<p>Este usuario todavía no tiene pedidos.</p>";
                return;
            }

            datos.forEach(pedido => {

                resultado.innerHTML +=
                    "<div>" +
                    "<h4>Pedido #" + pedido.id + "</h4>" +
                    "<p>Fecha: " + pedido.fecha_pedido + "</p>" +
                    "<p>Total: " + pedido.total + " €</p>" +
                    "</div>";

            });

        });

}