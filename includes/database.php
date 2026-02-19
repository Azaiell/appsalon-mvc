<?php

$db = mysqli_connect( //estas variables las estamos pasando desde .envaa través de app.php, ocultamos así la información de la base de datos
    $_ENV['DB_HOST'],
    $_ENV['DB_USER'], 
    $_ENV['DB_PASS'], 
    $_ENV['DB_NAME']
);

$db->set_charset('utf8'); //le ponemos los acentos y las ñ para que todo funcione en el deploytmen


if (!$db) {
    echo "Error: No se pudo conectar a MySQL.";
    echo "errno de depuración: " . mysqli_connect_errno();
    echo "error de depuración: " . mysqli_connect_error();
    exit;
}
