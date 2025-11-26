<!DOCTYPE html>

<!--  Formulario para registrar productos nuevos-->

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>
<body>
    <h1>REGISTRAR PRODUCTOS</h1>
    <hr>
    <form action="" method="POST">

        <input type="text" name="nombre" placeholder="Nombre del producto">
        <br><br>

        <input type="number" name="precio" step="0.01" placeholder="Precio ($0.00)">
        <br><br>

        <input type="text" name="marca" placeholder="Marca del producto">
        <br><br>

        <input type="submit" name="enviar" value="enviar">

    </form>

    <a href="index.php?controller=user&action=consult">
        <button>ir a registrar usuario</button>
    </a>

</body>
</html>