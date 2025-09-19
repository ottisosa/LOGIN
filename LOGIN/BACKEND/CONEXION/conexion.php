<?php


    // CONEXION A LA BASE DE DATOS  //
    function connection(){

    $host = "localhost";
    $usuario = "root";
    $password = "";   // SI NO TIENE CONTRASEÑA SE PONEN SOLO LAS COMILLAS "" //
    $bd = "loginbd";        //ACA VA EL NOMBRE DE LA BASE DE DATOS   //
    $puerto = 3306;  // PUERTO PREDETERMINADO (PODRIA VARIAR) //
    $conn = new mysqli($host, $usuario, $password, $bd, $puerto);         // LOS PARAMETROS VAN TODOS EN EL ORDEN EN EL QUE SE DECLARARON LAS VARIABLES  //

    return $conn;
    
}

?>