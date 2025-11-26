<!DOCTYPE html>
<!-- Formulario para el llenado de nuevos usuarios-->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
<body>
    <h1>Registrar usuario</h1>
    <hr>

    <form action="" method="POST">

    <b><label for="nombre"> NOMBRE: </label></b>
    <input type="text" name="nombre">
    <br><br>

    <b><label for="edad"> EDAD: </label></b>
    <input type="number" name="edad" min="1" max="120">
    <br><br>

    <b><label for="fecha"> FECHA: </label></b>
    <input type="date" name="fecha">
    <br><br>

    <b><label for="pass"> Contraseña: </label></b>
    <input type="password" name="pass">
    <br><br>

    <input type="submit" name="enviar" value="enviar">



    </form>

    <a href="index.php?action=consult">
        <button>ir a listas</button>
    </a>

    <a href="index.php?controller=report&action=generate_report">
        <button>Mi Avance</button>
    </a>

</body>
</html>