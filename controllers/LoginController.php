<?php

namespace Controllers;

use Classes\Email;
use Model\Usuario;
use MVC\Router;

class LoginController {
    public static function login(Router $router) { //recordamos que esto instancia la clase

        $alertas = [];

        $auth = new Usuario; //instanciamos usuario para poder mantener la información que se ha puesto en la vista

        if($_SERVER['REQUEST_METHOD'] === 'POST') { //creando el if para lo que tiene que pasar cuando requiera post en lugar de get
            $auth = new Usuario($_POST); //le metemos los datos del usuario

            $alertas = $auth->validarLogin();

            if(empty($alertas)) {
                //Comprobar que exista el usuario
                $usuario = Usuario::where('email', $auth->email); //como aquí he instanciado antes, no falla VSC, en fin, le digo que haga una consulta y seleccione el registro que coincida con el email

                if($usuario) {
                    //Verificar password y usuario confirmado
                    $usuario = $usuario instanceof Usuario ? $usuario : new Usuario((array)$usuario);
                    if($usuario->comprobarPasswordAndVerificado($auth->password)) { //porque retorna un true :D
                        //Autenticar al usuario
                        session_start(); //recordamos que esto sólo nos tiende el puente a la sesión para permitirnos acceder a cosas como por ejemplo la superglobal $_SESSION
                         //aquí se ha vuelto a liar VSC aunque estaba instanciado, resultará por el where

                        $_SESSION['id'] = $usuario->id;
                        $_SESSION['nombre'] = $usuario->nombre . " " . $usuario->apellido;
                        $_SESSION['email'] = $usuario->email;
                        $_SESSION['login'] = true; //metemos un campo en el array de SESSION que confirma el login de inicio de sesión

                        //Redireccionar según admin o no
                        if($usuario->admin === "1") { //importante que los usuarios no pueden cambiar el admin, sólo tú o la persona que lleve la página
                            $_SESSION['admin'] = $usuario->admin ?? null; //aquí hay que asegurarse de que no marque errores

                            header('Location: /admin');
                        } else {
                            header('Location: /cita');
                        }

                    }
                } else {
                    Usuario::setAlerta('error', 'Usuario no encontrado'); //añadimos la alerta nueva al array
                }
            }
        }

        $alertas = Usuario::getAlertas(); //actualizamos las alertas

        $router->render('auth/login', [
            'alertas' => $alertas,
            'auth' => $auth //lo mismo, esto resulta para que mantenga el email en la vista
        ]);
    }

    public static function logout() {
        
        if (session_status() === PHP_SESSION_NONE) { //esto resulta para que no salte el aviso de que ya hay una iniciada mientras se aclara ese tema
            session_start(); //esto se pone sólo para acceder a los datos de SESSION y poder pasarlos a la vista, de hecho va a ignorar el inicio de sesión porque ya hay una
        }

        $_SESSION = []; //limpiamos la sesión

        header('Location: /'); //lo devolvemos al login
    }

    public static function olvide(Router $router) {

        $alertas = [];
        //Validar que el usuario exista
        $usuario = new Usuario;

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth = new Usuario($_POST);
            $alertas = $auth->validarEmail();

            if(empty($alertas)) {
                //Verificar el email
                $usuario = Usuario::where('email', $auth->email);

                $usuario = $usuario instanceof Usuario ? $usuario : new Usuario((array)$usuario); //aquí se ha vuelto a liar VSC aunque estaba instanciado, resultará por el where

                if($usuario && $usuario->confirmado === "1") {

                    //Generar un token
                    $usuario->crearToken();

                    $usuario->guardar(); //guardamos el token nuevo

                    //Enviar el email
                    $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
                    $email->enviarInstrucciones();

                    //Alerta de éxito
                    Usuario::setAlerta('exito', 'Revisa tu email');
                } else {
                    Usuario::setAlerta('error', 'Usuario no encontrado o no confirmado');
                }
            }            
        }

        $alertas = Usuario::getAlertas(); //actualizamos las alertas

        $router->render('auth/olvide', [
            'alertas' => $alertas,
            'usuario' => $usuario
        ]);
    }

    public static function recuperar(Router $router) {
        $alertas = [];
        $error = false;

        $token = s($_GET['token']);

        $usuario = Usuario::where('token', $token);

        if(empty($usuario)) {
            Usuario::setAlerta('error', 'Token no Válido');
            $error = true;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            //Leer el nuevo password y guardarlo

            $password = new Usuario($_POST);

            $alertas = $password->validarPassword();

            if(empty($alertas)) {
                $usuario = $usuario instanceof Usuario ? $usuario : new Usuario((array)$usuario);

                $usuario->password = null; //vacío el password anterior

                $usuario->password = $password->password; //y le meto el nuevo
                $usuario->hashPassword(); //hasheado
                $usuario->token = null;

                $resultado = $usuario->guardar(); //y metemos todo en la base de datos
                if($resultado) {
                    header('Location: /');
                }
            }
        }

        $alertas = Usuario::getAlertas();

        $router->render('auth/recuperar', [
            'alertas' => $alertas,
            'error' => $error
        ]);
    }

    public static function crear(Router $router) {

        //Instanciar usuario
        $usuario = new Usuario;

        //Alertas vacías
        $alertas = []; //para que esté vacío cuando se visite

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $usuario->sincronizar($_POST); //itera los datos enviados por POST y sincroniza el objeto vacío que hemos instanciado (Usuario) con los datos enviados
            $alertas = $usuario->validarNuevaCuenta();

            //Revisar que el array de alertas esté vacío
            if(empty($alertas)) {
                //Verificar que el usuario no está registrado
                $resultado = $usuario->existeUsuario(); //aquí se escribe $resultado porque resulta lo que nos está devolviendo la función, para recogerlo (quedaría algo así como $resultado = $resultado = $db->query($query), de tal manera que ahora lo tengo aquí)

                if($resultado->num_rows) { //porque le he pasado el mismo objeto :D
                    $alertas = Usuario::getAlertas(); //en caso de que ya exista, manda el mensaje a alertas y este lo manda a la vista
                } else {
                    //No está registrado -> creamos la cuenta, le dejamos pasar a la base de datos

                    //Hashear el Password
                    $usuario->hashPassword(); //esto lo hacemos así porque los usuarios se registran ellos mismos, así que hay que automatizar el proceso de otra manera

                    //Generar un token único
                    $usuario->crearToken();

                    //Enviar un email, esto resulta mucho código, así que vamos a crear una clase nueva que lleve las funciones para no cargar tanto este controlador
                    $email = new Email($usuario->email, $usuario->nombre, $usuario->token);

                    $email->enviarConfirmacion(); //maravilloso, subarasy

                    //Crear el usuario
                    $resultado = $usuario->guardar(); //creamos o actualizamos el usuario en la BD antes de confirmar la cuenta (ineficiente, pero hace falta para poder comparar el token de la base de datos y el del correo)

                    if($resultado) {
                        header('Location: /mensaje');
                    }

                }
            }
        }

        $router->render('auth/crear-cuenta', [
            'usuario' => $usuario, //(además, mantiene lo que has escrito aunque refresques)
            'alertas' => $alertas
        ]);
    }

    public static function mensaje(Router $router) {
        $router->render('auth/mensaje');
    }

    public static function confirmar(Router $router) {
        $alertas = [];

        $token = s($_GET['token']); //obtenemos el token de get que lo ha conseguido con la url escrita en el enlace de confirmación y lo sanitizamos

        
        $usuario = Usuario::where('token', $token); //metemos en la variable $usuario toda la información de la línea de ese token, ya que el método where ya se encarga de generar un array con esa información y retornarla
        
        

        //Validar que hay un usuario
        if(empty($usuario)) {
            //Mostrar mensaje de error
            Usuario::setAlerta('error', 'Token No Válido'); //setAlerta introduce en las clases del SCSS de alertas y agrega el mensaje al array, luego el archivo alertas.php se encarga de leerlo
        } else {
            //Modificar usuario confirmado
            $usuario = $usuario instanceof Usuario ? $usuario : new Usuario((array)$usuario); //esto está sólamente para que deje de marcar en puto rojo lo qué sí está bien pero el lector no entiende porque resulta demasiado dinámico
            $usuario->confirmado = "1"; //según el chat aunque salga undefined sí funciona con PHP
            $usuario->token = null;
            $usuario->guardar();
            Usuario::setAlerta('exito', 'Cuenta comprobada Correctamente');
        }

        $alertas = Usuario::getAlertas(); //para leer la alerta que le hemos metido arriba
        $router->render('auth/confirmar-cuenta', [
            'alertas' => $alertas
        ]);
    }

    public static function cita(Router $router) {

        $router->render('/cita');
    }

    public static function admin(Router $router) {

        $router->render('/admin');
    }
}