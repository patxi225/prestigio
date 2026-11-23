<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>


<form class="formulario-usuario" action="index.php?controller=usuario&action=registrar" method="POST">


        <h1>CREAR CUENTA</h1>

    <label>Nombre</label>
    <input type="text" name="nombre" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>contraseña</label>
    <input type="password" name="password" required>
    <label>Teléfono</label>
    <input type="text" name="telefono">
    <label>dirección</label>
    <input type="text" name="direccion">
    <label>dia de nacimiento</label>
    <input type="date" name="fecha_nacimiento">

    <button type="submit">REGISTRARME</button>



</form>

<p class="enlace-usuario">
    Ya tienes cuenta?
    <a href="index.php?controller=usuario&action=login">Iniciar sesion</a>
</p>
