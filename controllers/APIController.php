<?php

namespace Controllers;

use Model\Cita;
use Model\CitaServicio;
use Model\Servicio;

class APIController {
    public static function index() {
        $servicios = Servicio::all();

        header('Content-Type: application/json');
        echo json_encode($servicios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); //lo convierte a json
    }

    public static function guardar() {

        $cita = new Cita($_POST);

        //$respuesta = [      //esto sólo se va a usar para comprobar que los datos llegan bien a través de postman o de thunder client
        //    'cita' => $cita
        //]; //array asociativo, cuando se use json encode se convertirá en json y eso permitirá leerlo en JS para poder usarlo, porque un array asociativo resulta equivalente un objeto en JS, $_POST accede al dato específico

        $resultado = $cita->guardar(); //este viene desde ActiveRecord, no confundir, una vez comprobado, se guardan de vd, postman ahora lo insertaría también eh, ojo, pero los usuarios no tienen postman :D así que hay que ponerlo en la interfaz, basta con recoger el id del usuario con un input hidden y va a retornar un resultado desde ActiveRecord


        //ahora, en $resultado ahora mismo tenemos el id de la cita porque lo retorna por la función guardar de ActiveRecords y el de los servicios por formdata, así que se extraen ambos: Almacena la Cita y el Servicio
        $id = $resultado['id']; //extraigo el id de cita


        //Almacena los servicios con el id de la cita
        $idServicios = explode(",", $_POST['servicios']); //este servicios está en post por el fetch y la variable datos del body en el JS, nos va a traer los id de los servicios como un string separado por comas, aquí no hay split, pero sí explode que hace lo mismo, esto convierte el string en un array con la información separada

        foreach($idServicios as $idServicio) { //iteramos haciendo un constructor porque viene como un array 
            $args = [
                'citaId' => $id, //le paso el id de citas que ha salido de guardar, que resulta el de la cita que se ha creado
                'servicioId' => $idServicio //le paso los id del array $idServicios
            ];
            $citaServicio = new CitaServicio($args); //instanciamos el modelo y le pasamos la info del array, y ya él los ocloca donde corresponden, id de citaServicio queda null
            $citaServicio->guardar(); //y como el id da null, lo guarda :D ahora guarda cada uno de los servicios con la misma referencia de la cita, una citaId puede guardar muchos ServicioId
        }

        //devolvemos una respuesta, que resulta la cita de arriba que tiene los datos, aquí sencillamente los hemos guardado en la otra tabla, pero sigue haciendo falta la info para pasarla a JS y que pueda hacer lo suyo para mostrarlo
        json_encode(['resultado' => $resultado]); //y se pasan a JSON

    }

    public static function eliminar() {

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id']; //obtenemos el id actual

            $cita = Cita::find($id); //lo buscamos en la DB
            $cita->eliminar(); //atpc

            header('Location:' . $_SERVER['HTTP_REFERER']); //redirecciona a la página en la que estábamos (como si la refrescaramos vaya), que podemos obtener de la super global SERVER
        }
    }
}