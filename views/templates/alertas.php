<?php
    foreach($alertas as $key => $mensajes)://para acceder a las alertas vamos a suar 2 foreach, uno para el array de alertas y otro para el array de error que está dentro del array de alertas, $key para poder agregar error y $alerta tiene los mensajes, al final estamos cogiendo el contenido del array y asignándole variables para poder trabajar con ello
        foreach($mensajes as $mensaje):
?>
    <div class="alerta <?php echo $key; //colocamos otra clase que resulta? exacto: error, como lo creamos nosotros no hace falta sanitizar ?>">
        <?php echo $mensaje; //muestra el mensaje ?>
    </div>
<?php

        endforeach;
    endforeach;
//la clave de esto resulta que cuando incluimos este archivo en otro, el servidor ejecuta el código al llegar al include, de esta manera, como a esas alturas el array alertas de setAlertas ya tiene algo, puede aparecer aquí
?>

