window.onload=()=> {

   
    let formElement = document.querySelector("#formReg")  // CONECTO LA VARIABLE CON EL FORMULARIO DE HTML CON EL ID //
    
    formElement.onsubmit = async (event) =>{
        event.preventDefault()  //  PARA QUE NO SE RECARGE LA PAGINA //
 
        let formData =  new FormData(formElement);
        let url =  "http://localhost/proyectos/LOGIN/BACKEND/CONTROLADOR/controlador.php?funcion=agregar"    // VARIABLE CON URL DE A DONDE SE VA A HACER LA CONSULTA //
 
        let config = {
            method: 'POST',
            body: formData
        }
 
        let respuesta = await fetch(url, config);  // VARIABLE PARA QUE ESPERE A QUE LA CONSULTA SE REALIZE //
 
        let datos = await respuesta.json();     // ESTO HACE UN ARCHIVO .json CON LOS DATOS SOLICITADOS  //
  
        console.log(datos);  //  PARA QUE MUESTRE LOS DATOS EN CONSOLA  //
  
        alert ("USUARIO AGREGADO CORRECTAMENTE");

 
    }
 
 }