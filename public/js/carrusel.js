console.log("CARRUSEL CARGADO");


var platos = [ {nombre: "Filetto Performante", eslogan: "LA EXCELENCIA EN CADA BOCADO", imagen: "img/filetto-carrusel.webp", precio: 30, id: 1},
    {nombre: "Burrata Italiana", eslogan: "LA ESENCIA DE ITALIA", imagen: "img/burrata-carrusel.webp", precio: 18, id: 2},
    { nombre: "Risotto Milanese", eslogan: "TRADICIÓN EN CADA CUCHARADA", imagen: "img/risotto-carrusel.webp", precio: 22, id: 3}
];

var posicion = 0;

function mostrarPlato() {


    document.getElementById("nombrePlato").textContent = platos[posicion].nombre;
    document.getElementById("eslogan").textContent = platos[posicion].eslogan;
    document.getElementById("imagenPlato").src = platos[posicion].imagen;
    document.getElementById("imagenPlato").alt = platos[posicion].nombre;
    document.getElementById("comprarPlato").textContent = "COMPRAR " + platos[posicion].precio + " €";
    document.getElementById("comprarPlato").href = "index.php?controller=producto&action=show&id=" + platos[posicion].id;
}
if (document.getElementById("anterior") != null) {

    document.getElementById("anterior").addEventListener("click", function () {

        posicion--;

        if (posicion < 0) {
            posicion = platos.length - 1;
        }

        mostrarPlato();

    });

    document.getElementById("siguiente").addEventListener("click", function () {

        posicion++;

        if (posicion >= platos.length) {
            posicion = 0;
        }

        mostrarPlato();

    });

}