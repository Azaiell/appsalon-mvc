<?php

namespace Controllers;

use MVC\Router;

class CitaController { //podría crearse otro modelo y llamarlo servicios, ejecutarlo en el controller y pasarlo a la vista para mostrarlo pero vamos a hacerlo de otra manera: con una API para consumirlo, que resulta como se hacen ahora las cosas
     public static function index(Router $router) {

        if (session_status() === PHP_SESSION_NONE) { //esto resulta para que no salte el aviso de que ya hay una iniciada mientras se aclara ese tema
            session_start(); //esto se pone sólo para acceder a los datos de SESSION y poder pasarlos a la vista, de hecho va a ignorar el inicio de sesión porque ya hay una
        }

        isAuth();

        $router->render('cita/index', [
            'nombre' => $_SESSION['nombre'], //hay que proteger las rutas, para eso isAuth
            'id' => $_SESSION['id']
        ]);
     }

}