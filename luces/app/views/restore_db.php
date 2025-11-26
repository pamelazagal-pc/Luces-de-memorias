<?php if(isset($restore)){ ?>

<!--codigo para la restauración de la base de datos, busca la ruta a restaurar-->
    <br><br>
    <div class="alert alert-success">
    <?php echo $restore; ?>
        </div>

        <script>
            setTimeout(function(){
            window.location.href = "/proyecto/luces/app/user_management/index.php?action=consultar";
            }, 3000);
        </script>

    <?php } ?>
