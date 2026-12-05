
document.getElementById("formularioLogin").addEventListener("submit", function(event) {

    event.preventDefault();

    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    fetch("index.php?controller=usuario&action=api", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            email: email,
            password: password
        })
    })
    .then(response => response.json())
    .then(datos => {

        if (datos.mensaje == "Login correcto") {

            sessionStorage.removeItem("admin");

            if (datos.rol == "admin") {
                sessionStorage.setItem("admin", "true");
                window.location.href = "index.php?controller=admin&action=index";
            } else {
                window.location.href = "index.php?controller=producto&action=home";
            }

        } else {

            document.getElementById("mensajeLogin").textContent = datos.mensaje;

        }

    });

});
