<?php
header("Access-Control-Allow-Origin:*");  // POLITICAS CORS QUE PARA PODER ACCEDER DESDE LIVESERVER--> DESPUES DE PROGRAMARLO SE ELIMINA ESTA LINEA POR SEGURIDAD 
require_once '../MODELO/modelo.php';

$funcion = $_GET['funcion'];  //  VARIABLE CON UN METODO GET CON EL ID FUNCION  //

switch ($funcion) {        // SWITCH PARA ELEGIR QUE FUNCION QUEREMOS ELEGIR //
    case "agregar":

        registrarUsuario();

        break;
    case "login":

        loginUsuario();

        break;
}

function loginUsuario()  // CREO UNA FUNCION PARA USARLA EN EL SWITCH  //
{
    
    $user = $_POST['user'];      //  VARIABLE QUE RECIBE DATOS A TRAVES DE POST EN EL HTML CON EL ID DEL HTML  //
    $password = $_POST['password'];
    $resultado = (new usuario())->loginUsuarioModelo($user, $password);   //  VARIABLE QUE EXTRAE LA CLASE USUARIO DE EL MODELO Y LLAMA A LA FUNCION loginUsuarioModelo DANDOLE LOS PARAMETROS QUE RECIBO DEL HTML  //
    echo json_encode($resultado);  
    
}

function registrarUsuario()
{
    $user = $_POST['user'];
    $password = $_POST['password'];
    $resultado = (new usuario())->registrarUsuarioModelo($user, $password);
    echo json_encode($resultado);
}
