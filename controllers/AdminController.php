<?php

namespace Controllers;

use Model\AdminCita;
use MVC\Router;

class AdminController {
    public static function index(Router $router) {

        if (session_status() === PHP_SESSION_NONE) { //esto resulta para que no salte el aviso de que ya hay una iniciada mientras se aclara ese tema
            session_start(); //esto se pone sólo para acceder a los datos de SESSION y poder pasarlos a la vista, de hecho va a ignorar el inicio de sesión porque ya hay una
        }

        isAdmin();

        $fecha = $_GET['fecha'] ?? $fecha = date('Y-m-d'); //pasando la fecha que hemos enviado por JS y validándola con checkdate que da true o false, date para obtener la fecha actual del servidor
        $fechas = explode('-', $fecha); //separamos el string en varios que quedan en forma de array
        if( !checkdate($fechas[1], $fechas[2], $fechas[0])) {
            header('Location: /404'); //:D
        } //y abajo se pasa el de fecha, el explode resulta sólo para comprobar

         

        //Consultar la base de datos, se hace así porque el modelo no puede consultar tanta tabla, así que se crea un query builder, pero eso más adelante, ahora lo haremos así:

        $consulta = "SELECT citas.id, citas.hora, CONCAT( usuarios.nombre, ' ', usuarios.apellido) as cliente, ";
        $consulta .= " usuarios.email, usuarios.telefono, servicios.nombre as servicio, servicios.precio  ";
        $consulta .= " FROM citas  ";
        $consulta .= " LEFT OUTER JOIN usuarios ";
        $consulta .= " ON citas.usuarioId=usuarios.id  ";
        $consulta .= " LEFT OUTER JOIN citasServicios ";
        $consulta .= " ON citasServicios.citaId=citas.id ";
        $consulta .= " LEFT OUTER JOIN servicios ";
        $consulta .= " ON servicios.id=citasServicios.servicioId ";
        $consulta .= " WHERE fecha = '{$fecha}' "; //y aquí se la ponemos, ahora el html sólo muestra las citas del día de hoy y las actualiza por día

        $citas = AdminCita::SQL($consulta);



        $router->render('admin/index', [
            'nombre' => $_SESSION['nombre'],
            'citas' => $citas,
            'fecha' => $fecha
        ]);
    }


}