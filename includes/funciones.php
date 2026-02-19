<?php

function debuguear($variable) : string {
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}

// Escapa / Sanitizar el HTML
function s($html) : string {
    $s = htmlspecialchars($html);
    return $s;
}

function esUltimo(string $actual, string $proximo): bool {

    if($actual !== $proximo) {
        return true;
    }
    return false;
}

// Función que revisa que el usuario esté login, para lo cual usaremos la variable login de login controler que se crea en el servidor así que no se puede generar de otra manera, tiene seguridad
function isAuth() : void { //void porque no toma nada, así que no retorna nada
    if(!isset($_SESSION['login'])) { //si no da true, pa tu casa
        header('Location: /');
    }
}

function isAdmin() : void { //no podemos usar isAuth porque los usuarios están Auth, al admin hay que darle permisos distintos
    if(!isset($_SESSION['admin'])) { //en el logincontroller le estamos guardando admin
        header('Location: /'); //atpc
    }
}