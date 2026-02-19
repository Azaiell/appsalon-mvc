<?php 

require_once __DIR__ . '/../includes/app.php';

use Controllers\AdminController;
use Controllers\APIController;
use Controllers\LoginController;
use Controllers\CitaController;
use Controllers\ServicioController;
use MVC\Router;

$router = new Router();

//Iniciar sesión
$router->get('/', [LoginController::class, 'login']);

$router->post('/', [LoginController::class, 'login']);


//Cerrar sesión
$router->get('/logout', [LoginController::class, 'login']);


//Recuperar Password
$router->get('/olvide', [LoginController::class, 'olvide']);
$router->get('/recuperar', [LoginController::class, 'recuperar']);

$router->post('/olvide', [LoginController::class, 'olvide']);
$router->post('/recuperar', [LoginController::class, 'recuperar']);


//Crear Cuenta
$router->get('/crear-cuenta', [LoginController::class, 'crear']);

$router->post('/crear-cuenta', [LoginController::class, 'crear']);


//Confirmar cuenta
$router->get('/confirmar-cuenta', [LoginController::class, 'confirmar']);
$router->get('/mensaje', [LoginController::class, 'mensaje']);


//AREA PRIVADA

//Acceso clientes
$router->get('/cita', [CitaController::class, 'index']);


//API de Citas
$router->get('/api/servicios', [APIController::class, 'index']);

$router->post('/api/citas', [APIController::class, 'guardar']); //URL invisible porque no va a tener HTML
$router->post('api/eliminar', [APIController::class, 'eliminar']); //no se haría así, con api y post, sino con un método DELETE, pero HTTP no soporte DELETE, otros frameworks sí

//CRUD de citas
$router->get('/servicios', [ServicioController::class, 'index']);
$router->get('/servicios/crear', [ServicioController::class, 'crear']); //estas las hemos definido en el index de admin en los enlaces
$router->get('/servicios/actualizar', [ServicioController::class, 'actualizar']);

$router->post('/servicios/crear', [ServicioController::class, 'crear']);
$router->post('/servicios/actualizar', [ServicioController::class, 'actualizar']);
$router->get('/servicios/eliminar', [ServicioController::class, 'eliminar']);

//Acceso administradores
$router->get('/admin', [AdminController::class, 'index']);


// Comprueba y valida las rutas, que existan y les asigna las funciones del Controlador
$router->comprobarRutas();