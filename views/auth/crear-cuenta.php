<h1 class="nombre-pagina">Crear Cuenta</h1>
<p class="descripcion-pagina">Llena el siguiente formulario para crear una cuenta</p>

<?php 
    include_once __DIR__ . "/../templates/alertas.php";
?>

<form class="formulario" method="POSt" action="/crear-cuenta">
    <div class="campo">
        <label for="nombre">Nombre</label> <!--el for resulta para que se pueda seleccionar, porque al hacer click lleva al id que hayas puesto, se vinculan for e id-->
        <input
            type="texto"
            id="nombre"
            placeholder="Tu Nombre"
            name="nombre"
            value="<?php echo s($usuario->nombre); //sanitiza el HTML en este input ?>"
        /> <!--el type email hace que aparezca la @ en un movil una vez se selecciona el campo y para que la validación lo trate como un email, el id va con el for, lo mismo en ambos, el placeholder se explica solo, el name permite leerlo como un array con post, hace tanta falta como el method y el action de arriba-->
    </div>

    <div class="campo">
        <label for="apellido">Apellido</label>
        <input
            type="texto"
            id="apellido"
            placeholder="Tu Apellido"
            name="apellido"
            value="<?php echo s($usuario->apellido); //sanitiza el HTML en este input ?>"
        /> <!--este type hace que el usuario no vea qué escribe-->
    </div>

    <div class="campo">
        <label for="telefono">Teléfono</label>
        <input
            type="tel"
            id="telefono"
            placeholder="Tu Teléfono"
            name="telefono"
            value="<?php echo s($usuario->telefono); //sanitiza el HTML en este input ?>"
        /> <!--este type hace que el usuario no vea qué escribe-->
    </div>

    <div class="campo">
        <label for="email">Email</label> <!--el for resulta para que se pueda seleccionar, porque al hacer click lleva al id que hayas puesto, se vinculan for e id-->
        <input
            type="email"
            id="email"
            placeholder="Tu Email"
            name="email"
            value="<?php echo s($usuario->email); //sanitiza el HTML en este input ?>"
        /> <!--el type email hace que aparezca la @ en un movil una vez se selecciona el campo y para que la validación lo trate como un email, el id va con el for, lo mismo en ambos, el placeholder se explica solo, el name permite leerlo como un array con post, hace tanta falta como el method y el action de arriba-->
    </div>

    <div class="campo">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            placeholder="Tu Password"
            name="password"
        /> <!--este type hace que el usuario no vea qué escribe, aquí no se mete un value porque no queremos que lo recuerde-->
    </div>

    <input type="submit" class="boton" value="Crear cuenta">
</form>

<div class="acciones">
    <a href="/">¿Ya tienes una cuenta? Inicia Sesión</a>
    <a href="/olvide">¿Olvidaste tu Password? Recupéralo</a>
</div>