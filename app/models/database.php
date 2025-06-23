<?php


function conectarDB() : mysqli{
    $db = new mysqli('localhost', 'root', '', 'gestion_dispositivos');

    if(!$db){
        echo "Error: no se pudo conectar a MySQL";
        echo "errno de depuración: ".mysqli_connect_errno();
        echo "error de depuración: ".mysqli_connect_error();
        exit;
    }
    return $db;
}