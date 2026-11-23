
<form class="formulario-usuario" action="index.php?controller=usuario&action=validarLogin" method="POST">

<h1>INICIAR SESIÓN</h1>

    <label>Email</label>
    <input type="email" name="email" required>
    <label>Contraseña</label>
    <input type="password" name="password" required>

    <button type="submit">INICIAR SESIÓN</button>

</form>

<p class="enlace-usuario">
    No tienes cuenta?
    <a href="index.php?controller=usuario&action=registro">Registrate</a>
</p>