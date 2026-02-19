<h1 class="nombre-pagina">Login</h1>
<p class="descripcion-pagina">Inicia sesión con tus datos</p>

<?php 
    include_once __DIR__ . "/../templates/alertas.php";
?>

<form class="formulario" method="POST" action="/">
    <div class="campo">
        <label for="email">Email</label> <!--el for resulta para que se pueda seleccionar, porque al hacer click lleva al id que hayas puesto, se vinculan for e id-->
        <input
            type="email"
            id="email"
            placeholder="Tu Email"
            name="email"
            value="<?php echo s($auth->email); //sanitiza el HTML en este input ?>"
        /> <!--el type email hace que aparezca la @ en un movil una vez se selecciona el campo y para que la validación lo trate como un email, el id va con el for, lo mismo en ambos, el placeholder se explica solo, el name permite leerlo como un array con post, hace tanta falta como el method y el action de arriba-->
    </div>

    <div class="campo">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            placeholder="Tu Password"
            name="password"
        /> <!--este type hace que el usuario no vea qué escribe-->
    </div>

    <input type="submit" class="boton" value="Iniciar Sesión">
</form>

<div class="acciones">
    <a href="/crear-cuenta">¿Aún no tienes una cuenta? Crear una</a>
    <a href="/olvide">¿Olvidaste tu Password? Recupéralo</a>
</div>