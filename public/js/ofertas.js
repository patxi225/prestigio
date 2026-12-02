// CAMBIAR ENTRE LAS OFERTAS Y SUS IMAGENES DE FONDO

if (document.getElementById("pestana5") != null) {

document.getElementById("pestana5").addEventListener("click", function () {

    document.getElementById("oferta5").classList.add("activa");
    document.getElementById("oferta3x2").classList.remove("activa");


    document.getElementById("pestana5").classList.add("activa");
    document.getElementById("pestana3x2").classList.remove("activa");
    document.querySelector(".ofertas-home").classList.remove("oferta-3x2");
});

document.getElementById("pestana3x2").addEventListener("click", function () {

    document.getElementById("oferta3x2").classList.add("activa");
    document.getElementById("oferta5").classList.remove("activa");


    document.getElementById("pestana3x2").classList.add("activa");
    document.getElementById("pestana5").classList.remove("activa");
    document.querySelector(".ofertas-home").classList.add("oferta-3x2");
})

};