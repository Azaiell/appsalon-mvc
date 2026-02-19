<h1 class="nombre-pagina">Olvide Password</h1>
<p class="descripcion-pagina">Restablece tu password escribiendo tu email a continuación</p>

<?php 
    include_once __DIR__ . "/../templates/alertas.php";
?>

<form class="formulario" method="POST" action="/olvide">
    <div class="campo">
        <label for="email">Email</label> <!--el for resulta para que se pueda seleccionar, porque al hacer click lleva al id que hayas puesto, se vinculan for e id-->
        <input
            type="email"
            id="email"
            placeholder="Tu Email"
            name="email"
        /> <!--el type email hace que aparezca la @ en un movil una vez se selecciona el campo y para que la validación lo trate como un email, el id va con el for, lo mismo en ambos, el placeholder se explica solo, el name permite leerlo como un array con post, hace tanta falta como el method y el action de arriba-->
    </div>

    <input type="submit" class="boton" value="Enviar Instrucciones">
</form>

<div class="acciones">
    <a href="/crear-cuenta">¿Aún no tienes una cuenta? Crear una</a>
    <a href="/">¿Ya tienes una cuenta? Inicia Sesión</a>
</div>