<?php 
use Model\ActiveRecord;
require __DIR__ . '/../vendor/autoload.php'; //esto arriba porque aquí vamos a extraer la dependencia de env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__); //registramos este archivo en env
$dotenv->safeLoad(); //guardamos y así ya podemos usar las variables de entorno que hemos creado en el .env  

require 'funciones.php';
require 'database.php';


// Conectarnos a la base de datos
ActiveRecord::setDB($db);