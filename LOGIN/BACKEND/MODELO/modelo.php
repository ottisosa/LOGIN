<?php

require_once "../CONEXION/conexion.php";  // HEREDA LO DE LA RUTA //

class usuario {   

    function loginUsuarioModelo($user, $password){  // FUNCION QUE HACE LA CONSULTA SQL QUE LLAMO EN EL controlador.php  //
        $conn = connection();   // GUARDO EN UNA VARIABLE LA FUNCION connection QUE VIENE DE LA RUTA DE ARRIBA  //
        $sql = "SELECT * FROM usuario WHERE usuario='$user' AND contra='$password'";  //  VARIABLE QUE GUARDA LA CONSULTA SQL CON LAS TABLAS DE LA BASE DE DATOS  //
        $respuesta = $conn->query($sql);  // USANDO LA FUNCION connection() HACE LA CONSULTA $sql Y LA ALMACENA EN $respuesta //
        $usuarios = $respuesta->fetch_all(MYSQLI_ASSOC);  // GUARDA EN $usuarios LA VARIABLE $respuesta Y GUARDA TODOS LOS USUARIOS DE LA BD //
        return $usuarios;  // DEVUELVE TODOS LOS USUARIOS //
    }

    function registrarUsuarioModelo($user, $password){
        $sql = "INSERT INTO usuario VALUES(0,'$user', '$password');";   // AGREGA UN USUARIO A LA BD CON LOS PARAMETROS id , usuario , contra  //
        $connection = connection();
        $respuesta = $connection->query($sql);
        return $respuesta;
    }
}