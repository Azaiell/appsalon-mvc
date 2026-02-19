<?php

namespace Controllers;

use Model\Servicio;
use MVC\Router;

class ServicioController {
    public static function index(Router $router) {

        if (session_status() === PHP_SESSION_NONE) { //esto resulta para que no salte el aviso de que ya hay una iniciada mientras se aclara ese tema
            session_start(); //esto se pone sólo para acceder a los datos de SESSION y poder pasarlos a la vista, de hecho va a ignorar el inicio de sesión porque ya hay una
        } //con iniciar sesión vale para tener la info disponible, no hace falta más

        isAdmin();

        $servicios = Servicio::all(); //traemos todos los registros de la tabla

        $router->render('/servicios/index', [
            'nombre' => $_SESSION['nombre'],
            'servicios' => $servicios //y los pasamos a la vista
        ]);
    }

    public static function crear(Router $router) {

        if (session_status() === PHP_SESSION_NONE) { //esto resulta para que no salte el aviso de que ya hay una iniciada mientras se aclara ese tema
            session_start(); //esto se pone sólo para acceder a los datos de SESSION y poder pasarlos a la vista, de hecho va a ignorar el inicio de sesión porque ya hay una
        } //con iniciar sesión vale para tener la info disponible, no hace falta más

        isAdmin();

        $servicio = new Servicio; //instanciamos el modelo plano, para que no nos marque undefinned
        $alertas = [];


        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $servicio->sincronizar($_POST); //le pasamos el objeto en memoria con los datos del post que ha hecho el usuario, ahora la instancia de Servicio tiene los datos, y al enviar el post se mantendrá en el formulario

            $alertas = $servicio->validar(); //validar

            if(empty($alertas)) { //guardamos y redirigimos 
                $servicio->guardar();
                header('Location: /servicios');
            }
        }

        $router->render('/servicios/crear', [
            'nombre' => $_SESSION['nombre'],
            'servicio' => $servicio,
            'alertas' => $alertas
        ]);
    }

    public static function actualizar(Router $router) {

        if (session_status() === PHP_SESSION_NONE) { //esto resulta para que no salte el aviso de que ya hay una iniciada mientras se aclara ese tema
            session_start(); //esto se pone sólo para acceder a los datos de SESSION y poder pasarlos a la vista, de hecho va a ignorar el inicio de sesión porque ya hay una
        } //con iniciar sesión vale para tener la info disponible, no hace falta más

        isAdmin();

        if(!is_numeric($_GET['id'])) return; //le decimos que si no hay id que pare todo, así validamos el acceso
        
        $servicio = Servicio::find($_GET['id']); //encuentra el que corresponde con ese id que te hemos pasado a través de la url
        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $servicio->sincronizar($_POST);

            $alertas = $servicio->validar();

            if(empty($alertas)) { //guardamos y redirigimos 
                $servicio->guardar();
                header('Location: /servicios');
            }
        }

        $router->render('/servicios/actualizar', [
            'nombre' => $_SESSION['nombre'],
            'servicio' => $servicio,
            'alertas' => $alertas
        ]);
    }

    public static function eliminar() { //este ya tiene el id porque se lo estamos pasando en el value del HTML

        if (session_status() === PHP_SESSION_NONE) { //esto resulta para que no salte el aviso de que ya hay una iniciada mientras se aclara ese tema
            session_start(); //esto se pone sólo para acceder a los datos de SESSION y poder pasarlos a la vista, de hecho va a ignorar el inicio de sesión porque ya hay una
        } //con iniciar sesión vale para tener la info disponible, no hace falta más

        isAdmin();

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $servicio = Servicio::find($id);

            $servicio->eliminar();
            header('Location: /servicios'); //refresca con el servicio eliminado yendo al mismo sitio
        }
    }
}