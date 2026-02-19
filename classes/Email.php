<?php

namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;

class Email {

    public $email;
    public $nombre;
    public $token;

    public function __construct($email, $nombre, $token) 
    {
        $this->email = $email;
        $this->nombre = $nombre; //recordamos que esto lo que hace resulta rellenar los atributos de arriba con lo que instanciemos en la función
        $this->token = $token;
    }

    public function enviarConfirmacion() { //no hace falta pasarle nada porque el objeto ya lo tiene todo

        //crear el objeto de email
        $mail = new PHPMailer();
        $mail->isSMTP(); //protocolo de envío de email
        $mail->Host = $_ENV['EMAIL_HOST']; //información sacada de mailtrap
        $mail->SMTPAuth = true;
        $mail->Port = $_ENV['EMAIL_PORT'];
        $mail->Username = $_ENV['EMAIL_USER']; //esto se hará con cualquier servicio que usemos de internet, algunas cobran por uso así que hay que ocultarlas para que nadie las pueda coger
        $mail->Password = $_ENV['EMAIL_PASS'];

        $mail->setFrom('cuentas@appsalon.com'); //atributo de la clase de phpmailer, configurada en la página y añadida con composer, aquí se colocaría el dominio una vez comprado, este resulta como un placeholder
        $mail->addAddress('cuentas@appsalon.com', 'AppSalon.com'); //lo mismo, dominio!!!
        $mail->Subject = 'Confirma tu cuenta';

        //Set HTML
        $mail->isHTML(TRUE); //vamos a usar html
        $mail->CharSet = 'UTF-8'; //acentos y ñ

        $contenido = "<html>";
        $contenido .= "<p><strong>Hola " . $this->nombre . "</strong> Has creado tu cuenta en App Salon, solo deves confirmarla presionando en el siguiente enlace</p>";
        $contenido .= "<p>Presiona aquí: <a href='" . $_ENV['PROJECT_URL'] . "/confirmar-cuenta?token=" . $this->token . "'>Confirmar Cuenta</a></p>"; //atención a cómo introducir el token en la URL, así resulta imposible visitar este enlace sin un token, además, al ponerlo después de la ?, lo que hay después se convierte en un elemento del array!
        $contenido .= "<p>Si no solicitaste esta cuenta, ignora el mensaje</p>";
        $contenido .= "</html>";

        $mail->Body = $contenido; //insertamos todo en el body

        //Enviar el mail
        $mail->send(); //esta función ya viene con PHPMailer
    }

    public function enviarInstrucciones() { //no hace falta pasarle nada porque el objeto ya lo tiene todo

        //crear el objeto de email
        $mail = new PHPMailer();
        $mail->isSMTP(); //protocolo de envío de email
        $mail->Host = $_ENV['EMAIL_HOST']; //información sacada de mailtrap
        $mail->SMTPAuth = true;
        $mail->Port = $_ENV['EMAIL_PORT'];
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];

        $mail->setFrom('cuentas@appsalon.com'); //atributo de la clase de phpmailer, configurada en la página y añadida con composer, aquí se colocaría el dominio una vez comprado, este resulta como un placeholder
        $mail->addAddress('cuentas@appsalon.com', 'AppSalon.com'); //lo mismo, dominio!!!
        $mail->Subject = 'Restablece tu Password';

        //Set HTML
        $mail->isHTML(TRUE); //vamos a usar html
        $mail->CharSet = 'UTF-8'; //acentos y ñ

        $contenido = "<html>";
        $contenido .= "<p><strong>Hola " . $this->nombre . "</strong> Has solicitado restablecer tu password, sigue el siguiente enlace para hacerlo</p>";
        $contenido .= "<p>Presiona aquí: <a href='" . $_ENV['PROJECT_URL'] . "/recuperar?token=" . $this->token . "'>Restablecer Password</a></p>"; //atención a cómo introducir el token en la URL, así resulta imposible visitar este enlace sin un token, además, al ponerlo después de la ?, lo que hay después se convierte en un elemento del array!
        $contenido .= "<p>Si no solicitaste esta cuenta, ignora el mensaje</p>";
        $contenido .= "</html>";

        $mail->Body = $contenido; //insertamos todo en el body

        //Enviar el mail
        $mail->send(); //esta función ya viene con PHPMailer
    }
}