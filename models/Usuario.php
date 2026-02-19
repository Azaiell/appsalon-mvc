<?php

namespace Model;

class Usuario extends ActiveRecord { //recordamos que esta clase tiene una referencia en memoria creando un objeto que resulta exactamente igual que lo que hay en la base de datos y tiene todos los métodos para interactuar con ella
    
    // Base de datos
    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id', 'nombre', 'apellido', 'email', 'password', 'telefono', 'admin', 'confirmado', 'token']; //normaliza los datos = itera los registros y los inserta en el objeto que se mantiene en memoria, espejo con las columnas

    public $id;
    public $nombre;
    public $apellido;
    public $email;
    public $password;
    public $telefono;
    public $admin;
    public $confirmado;
    public $token;

    public function __construct($args = []) {  //contructor para hacer el objeto
        $this->id = $args['id'] ?? null; //resulta un array asociativo y si no hay id se le pone null
        $this->nombre = $args['nombre'] ?? '';
        $this->apellido = $args['apellido'] ?? '';
        $this->email = $args['email'] ?? '';
        $this->password = $args['password'] ?? '';
        $this->telefono = $args['telefono'] ?? '';
        $this->admin = $args['admin'] ?? '0';
        $this->confirmado = $args['confirmado'] ?? '0';
        $this->token = $args['token'] ?? '';
    }

    //Ahora mismo puedo introducir datos en el formulario y los mantiene por el método crear de logincontroller, pero no da ninguna retroalimentación ni hace nada, así que:

    //Mensajes de validación para crear una cuenta
    public function validarNuevaCuenta() {
        if(!$this->nombre) { //recordamos que $this hace referencia a la clase que se está instanciando (usuario)
            self::$alertas['error'] [] = 'El nombre del Cliente es Obligatorio'; //esos [] resulta para que se coloque al final, el mensaje se mete en el array alertas, error
        }
        if(!$this->apellido) { //recordamos que $this hace referencia a la clase que se está instanciando (usuario)
            self::$alertas['error'] [] = 'El apellido del Cliente es Obligatorio'; //esos [] resulta para que se coloque al final, el mensaje se mete en el array alertas, error
        }
        if(!$this->email) { //recordamos que $this hace referencia a la clase que se está instanciando (usuario)
            self::$alertas['error'] [] = 'Introduce un email válido'; //esos [] resulta para que se coloque al final, el mensaje se mete en el array alertas, error
        }
        if(!$this->password) { //recordamos que $this hace referencia a la clase que se está instanciando (usuario)
            self::$alertas['error'] [] = 'Introduce un password'; //esos [] resulta para que se coloque al final, el mensaje se mete en el array alertas, error
        }
        if(strlen($this->password) < 6) {
            self::$alertas['error'] [] = 'El password debe contener al menos 6 caracteres';
        }
        if(!$this->telefono) { //recordamos que $this hace referencia a la clase que se está instanciando (usuario)
            self::$alertas['error'] [] = 'Introduce un teléfono válido'; //esos [] resulta para que se coloque al final, el mensaje se mete en el array alertas, error
        }

        return self::$alertas; //y devuelve el array con esa información
    }

    public function validarLogin() {
        if(!$this->email) {
            self::$alertas['error'] [] = 'El email es obligatorio';
        }
        if(!$this->password) {
            self::$alertas['error'] [] = 'El password es obligatorio';
        }

        return self::$alertas; //para que devuelva las alertas a donde las llamemos
    }

    public function validarEmail() {
        if(!$this->email) {
            self::$alertas['error'] [] = 'El email es obligatorio';
        }

        return self::$alertas; //para que devuelva las alertas a donde las llamemos
    }

    public function validarPassword() {
        if(!$this->password) { //recordamos que $this hace referencia a la clase que se está instanciando (usuario)
            self::$alertas['error'] [] = 'Introduce un password'; //esos [] resulta para que se coloque al final, el mensaje se mete en el array alertas, error
        }
        if(strlen($this->password) < 6) {
            self::$alertas['error'] [] = 'El password debe contener al menos 6 caracteres';
        }

        return self::$alertas; //para que devuelva las alertas a donde las llamemos
    }

    //revisa si el usuario existe
    public function existeUsuario() {
        $query = "SELECT * FROM " . self::$tabla . " WHERE email = '" . $this->email . "' LIMIT 1"; //self::$tabla por la declaración de la variable más arriba, le digo que seleccione todos los datos de la línea que corresponde al email que se ha pasado

        $resultado = self::$db->query($query); //el método de query viene de la base de datos misma

        if($resultado->num_rows) { //sintaxis de flecha porque ese array resulta un objeto my_sqli, num_row porque si está ya registrado esa propiedad tendrá un 1 (trae 1 resultado)
            self::$alertas['error'] [] = 'El usuario ya está registrado';
        }

        return $resultado; //devuelvo el objeto aunque salte la alerta
    }

    public function hashPassword() {
        $this->password = password_hash($this->password, PASSWORD_BCRYPT); //función de php integrada, qué hará? PASSWORD_BCRYPT le dice qué algoritmo usar para hashear
    }

    public function crearToken() {
        $this->token = uniqid(); //función de php que crea una combinación de 13 dígitos única (además lo cambia cada vez)
    }

    public function comprobarPasswordAndVerificado($password) {
        //el mismo password siempre tiene el mismo hasheo, así que puede coincidir
        $resultado = password_verify($password, $this->password); //verify este ya hace la comparación y devuelve true o false

        if(!$resultado || !$this->confirmado) { //porque 0 se lee como false en binario
            self::$alertas['error'] [] = 'Password Incorrecto o tu cuenta no está confirmada';
        } else {
            return true;
        }
    }
}