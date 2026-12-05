
<form class="formulario-usuario" id="formularioLogin">

    <h1>INICIAR SESIÓN</h1>

    <label>Email</label>
    <input type="email" id="email" required>

    <label>Contraseña</label>
    <input type="password" id="password" required>

    <button type="submit">INICIAR SESIÓN</button>

    <p id="mensajeLogin"></p>

</form>

<p class="enlace-usuario">
    No tienes cuenta?
    <a href="index.php?controller=usuario&action=registro">Registrate</a>
</p>

<script src="/prestigio/js/login.js"></script>
