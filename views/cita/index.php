<h1 class="nombre-pagina">Crear Nueva Cita</h1>
<p class="descripcion-pagina">Elige tus Servicios y Rellena con tus Datos</p>

<?php 
    include_once __DIR__ . '../templates/barra.php';
?>


<!-- Como vamos a crear una API se va a usar mucho JS -->
<div id="app">
    <nav class="tabs"> <!-- recordamos que se pueden crear atributos personalizados con data-loquequieras -->
        <button class="actual" type="button" data-paso="1">Servicios</button>
        <button type="button" data-paso="2">Información Cita</button>
        <button type="button" data-paso="3">Resumen</button>
    </nav>
    <div id="paso-1" class="seccion">
        <h2>Servicios</h2>
        <p class="text-center">Elige tus servicios a continuación</p>
        <div id="servicios" class="listado-servicios"></div>

    </div>
    <div id="paso-2" class="seccion">
        <h2>Tus Datos y Cita</h2>
        <p class="text-center">Coloca tus datos y fecha de tu cita</p>
        
        <form class="formulario"><!-- Sin action ni método, lo va a guardar todo en un objeto de JS -->
            <div class="campo">
                <label for="nombre">Nombre y Apellido</label> <!-- Ahora, el nombre ya está en la base de datos, y se lo podemos rellenar automáticamente, para eso se va al controlador -->
                <input
                    id="nombre"
                    type="text"
                    placeholder="Tu Nombre" 
                    value="<?php echo $nombre; ?>"
                    disabled
                />
            </div>

            <div class="campo">
                <label for="fecha">Fecha</label>
                <input
                    id="fecha"
                    type="date"
                    min="<?php echo date('Y-m-d', strtotime('+1 day')) ; //esto resulta la hostia para que las reservas se tengan que hacer con cierto tiempo?>"
                />
            </div>

            <div class="campo">
                <label for="hora">Hora</label>
                <input
                    id="hora"
                    type="time"
                />
            </div>
            <input type="hidden" id="id" value="<?php echo $id; //recordamos que le pasamos los datos desde el controler, esos datos no tienen por qué resultar sólo html, de hecho el html llega por el router, no por los controllers, bueno, le añadimos este para tener el id del usuario que resulta lo que nos hace falta?>" >
        </form>
    </div>
    <div id="paso-3" class="seccion contenido-resumen">
        <h2>Resumen</h2>
        <p class="text-center">Verifica que la información está correcta</p>
        
        
    </div>

    <div class="paginacion">
        <button
            id="anterior"
            class="boton"
        >&laquo; Anterior</button> <!--aquí se le pone una entidad, en este caso para que le añada unas flechas-->

        <button
            id="siguiente"
            class="boton"
        >Siguiente &raquo;</button> <!-- l de left r de right-->
    </div>

</div>

<!-- recordamos que esto se añade al final porque implica JS-->

<?php //cargamos el script de js y el de sweet alert, nos dará acceso a un objeto que se llama Swal
    $script = "
    <script src='https:cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script src='build/js/app.js'></script>
    ";
?>