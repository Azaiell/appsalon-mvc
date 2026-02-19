<h1 class="nombre-pagina">Recuperar Password</h1>
<p class="descripcion-pagina">Coloca tu nuevo password ac continuación</p>

<?php include_once __DIR__ . '/../templates/alertas.php'; //metemos el template de alertas para tenerlo disponible en esta página ?>

<?php if($error) return; //le interrumpo la vista y no muestra lo siguiente?> 

<form class="formulario" method="POST">
    <div class="campo">
        <label for="password">Password</label> <!--el for resulta para que se pueda seleccionar, porque al hacer click lleva al id que hayas puesto, se vinculan for e id-->
        <input
            type="password"
            id="password"
            placeholder="Tu Nuevo Password"
            name="password"
        /> <!--el type email hace que aparezca la @ en un movil una vez se selecciona el campo y para que la validación lo trate como un email, el id va con el for, lo mismo en ambos, el placeholder se explica solo, el name permite leerlo como un array con post, hace tanta falta como el method y el action de arriba-->
    </div>

    <input type="submit" class="boton" value="Guardar Nuevo Password">
</form>

<div class="acciones">
    <a href="/">¿Ya tienes cuenta? Iniciar Sesión</a>
    <a href="/crear-cuenta">¿Aún no tienes cuenta? Obtener una</a>
</div>