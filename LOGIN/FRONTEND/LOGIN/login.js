window.onload = () => {


   let formElement = document.querySelector("#formulario")  // CONECTO LA VARIABLE CON EL FORMULARIO DE HTML CON EL ID //
console.log( formElement);
   formElement.onsubmit = async (event) => {
    
       event.preventDefault();  //  PARA QUE NO SE RECARGE LA PAGINA //

       let formData = new FormData(formElement);  // CREO EL OBJETO DE TIPO FormData Y LO ALMACENO EN LA VARIABLE formData //

       let url =  "http://localhost/PROYECTOS/LOGIN/BACKEND/CONTROLADOR/controlador.php?funcion=login"    // VARIABLE CON URL DE A DONDE SE VA A HACER LA CONSULTA  Y CON LOS QUERY PARAMS A TRAVES DEL METODO GET (controlador.php?funcion=login)  //
 
       let config = {
           method: 'POST',  // METODO POR EL CUAL VAMOS A ENVIAR LOS DATOS AL BACKEND //
           body: formData
       }

       let respuesta = await fetch(url, config);  // FETCH ES PARA HACER CONSULTAS AL BACKEND, SI ES NECESARIO ENVIAR DATOS SE USA CONFIG, SI NO SE NECESITA SOLO VA EL URL//

       let datos = await respuesta.json();     // ESTO HACE UN ARCHIVO .json CON LOS DATOS SOLICITADOS  //

       //console.log(datos);  //  PARA QUE MUESTRE LOS DATOS EN CONSOLA  //

       if (datos.length > 0) {
           window.location.href="../PRINCIPAL/principal.html";    //  SI EL USER Y PASS COINCIDEN CON LA BASE DE DATOS QUE TE ENVIE A ESE HTML  //
       } else {
           alert("ERROR: USUARIO O EL PASSWORD SON INCORRECTOS");   //  SI NO COINCIDEN QUE SALTE LA ALERTA  // 
       }
   }

}
