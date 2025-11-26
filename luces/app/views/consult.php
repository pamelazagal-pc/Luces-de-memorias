


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>listas</title>
</head>
<body>
    <!-- Codigo para mostrar los registros de usuarios-->
    <h1>listas</h1>
    <hr>

    <?php if (isset($_GET['error'])): ?>
        <p style="color: red; font-weight: bold; text-align: center; margin: 10px 0;">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </p>
    <?php endif; ?>

    <?php if (isset($_GET['message'])): ?>
        <p style="color: green; font-weight: bold; text-align: center; margin: 10px 0;">
            <?php echo htmlspecialchars($_GET['message']); ?>
        </p>
    <?php endif; ?>

    <table border="2"> 
    
    <thead>
        <th>id</th>
        <th>nombre</th>
        <th>edad</th>
        <th>fecha</th>
        <th>acciones</th>
    </thead>

    <tbody>
        <?php
        while($row = $usuarios -> fetch_assoc()){
        ?>
        
            <tr>
            <td><?php  echo $row['id_list']; ?> </td>
            <td><?php  echo $row['nombre']; ?> </td>
            <td><?php  echo $row['edad']; ?> </td>
            <td><?php  echo $row['fecha']; ?> </td>
            <td>
                <a href="">
                <button>editar</button>
                </a>

                <a href="">
                <button>eliminar</button>
                </a>
            </td>
            
            </tr>



<?php
        }
?>
    </tbody>
    
    </table>


</body>
</html>