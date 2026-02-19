<h1 class="nombre-pagina">Actualizar Servicio</h1>
<p class="descripcion-pagina">Modifica el servicio cambiandolos en el formulario</p>

<?php 
    include_once __DIR__ . '/../templates/barra.php';
    include_once __DIR__ . '/../templates/alertas.php';
?>

<form method="POST" class="formulario"> <!--le quitamos el action para que no pierda la referencia del id que le hemos pasado a la URL-->
    <?php include_once __DIR__ . '/formulario.php'; ?>  

    <input type="submit" class="boton" value="Actualizar" />
</form>