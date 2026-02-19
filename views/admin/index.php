<h1 class="nombre-pagina">Panel de Administración</p>

<?php 
    include_once __DIR__ . '../templates/barra.php';
?>

<h2>Buscar Citas</h2>

<div class="busqueda">
    <form class="formulario">
        <div class="campo">
            <label for="fecha">Fecha</label>

            <input
                id="fecha"
                type="date"
                name="fecha"
                value="<?php echo $fecha; ?>"
            />
        </div>
    </form>
</div>

<!--
ahora hay que mostrar las citas del día, pero las tablas están muy fragmentadas, así que se usa un JOIN para unirlas

SELECT * FROM citas 
LEFT OUTER JOIN usuarios 
ON citas.usuariosId=usuarios.id 
LEFT OUTER JOIN citasServicios 
ON citasServicios.citaId=citas.id
LEFT OUTER JOIN servicios
ON servicios.id=citasServicios.servicioId
WHERE fecha = "2026-02-17";

tipo de JOIN y condición ON

FULL JOIN -> todo :)
INNER JOIN hace lo mismo pero muestra todos los que tienen valores
RIGHT JOIN las cambia de posición y trae todos los resultados de la tabla de la derecha, así que muestra cosas que no hacen falta

cómo seleccionar la información que hace falta:

cambiar el * por lo que quieres, CONCAT une dos datos al seleccionarlos, le puedes meter espacios con ' '  y darle un alias con as para no tener que estar escribiendo esa locura todo el rato luego:
SELECT citas.id, citas.hora, CONCAT(usuarios.nombre, ' ', usuarios.apellido) as cliente, usuarios.email, usuarios.telefono, servicios.nombre as servicio, servicios.precio 

ahora se crea un modelo que tenga en memoria las columnas seleccionadas, para que haga la consulta desde php y extraiga los datos requeridos, esa consulta se hace en admincontroller
-->

<?php
    if(count($citas) === 0) { //count cuenta cuántos elementos tiene un array
        echo "<h2>No hay Citas en esta Fecha</h2>"; //si el array de citas está vacío se muestra esto al cambiar la fecha
    }
?>

<div id="citas-admin">
    <ul class="citas">
            <?php
                $idCita = 0; //esto para que no salga undefinned
                foreach($citas as $key => $cita) { //$key para registrar el índice del array, diferente del id

                    if($idCita !== $cita->id) { //este resulta para que no duplique cada id del cliente
                        $total = 0; //pongo el total en 0 al principio del if porque sólo se va a ejecutar una vez por id

                        
            ?>
            <li>
                    <p>ID: <span><?php echo $cita->id; ?></span></p>
                    <p>Hora: <span><?php echo $cita->hora; ?></span></p>
                    <p>Cliente: <span><?php echo $cita->cliente; ?></span></p>
                    <p>Email: <span><?php echo $cita->email; ?></span></p>
                    <p>Teléfono: <span><?php echo $cita->telefono; ?></span></p>

                    <h3>Servicios:</h3> <!--dentro del if para que lo imprima una vez por id del cliente-->
            <?php 
                $idCita = $cita->id; //este siempre tendrá el último id, así compara el siguiente id con el que ha iterado
            } //if 
                $total += $cita->precio; //tiene que ir después del if para que sume todas las veces que itere por servicio
            ?>
                    <p class="servicio"><?php echo $cita->servicio . " " . 
                    $cita->precio; //y esto fuera del if ?></p>

            <?php
                $actual = $cita->id; //este nos da el id en que estamos
                $proximo = $citas[$key + 1]->id ?? 0; //este el índice en el array de la BD, identifica el último registro que tiene el mismo id, creamos una variable que resulta el total, inicia en 0 y cada vez que se itere va sumando el precio, y cuando esté en el último ya se puede imprimir el total

                if(esUltimo($actual, $proximo)) { ?>
                    <p class="total">Total: <span>$ <?php echo $total; ?></span></p>

                    <form action="/api/eliminar" method="POST">
                        <input type="hidden" name="id" value="<?php echo $cita->id; //traemos el id de la cita en un campo oculto ?>">
                        
                        <input type="submit" class="boton-eliminar" value="Eliminar Cita"> <!--estamos usando un form pero realmente resulta un botón-->
                    </form>
                <?php } //el otro if       
                } //foreach, eliminamos el cierre del li para que html lo cierre automáticamente, así no sale uno de los servicios separado de los demás, porque por algún motivo lo muestra así si lo cierras ?>
    </ul>
</div>

<?php
    $cript = "<script src='build/js/buscador.js'></script>" //para añadir que cambie la información filtrando por fechas
?>