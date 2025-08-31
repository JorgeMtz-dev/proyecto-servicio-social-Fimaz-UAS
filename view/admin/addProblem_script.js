// view/admin/addProblem_script.js

document.addEventListener("DOMContentLoaded", function () {

    const btnGuardar = document.getElementById("submit-btn");
    const form = document.getElementById("formProblema");

    btnGuardar.addEventListener("click", function (event) {
        event.preventDefault();
        ///
        const pregunta = document.getElementById("pregunta").value.trim();
        const respuesta = document.getElementById("respuesta").value;
        const explicacion = document.getElementById("explicacion").value.trim();
        const tipo = document.querySelector('input[name="tipo"]').value;
        const opciones = Array.from(document.querySelectorAll('textarea[name="opciones[]"]'))
        .map(textarea => textarea.value.trim())
        .join('~');

        if(!pregunta)return;
        if(!respuesta)return;
        if(!explicacion)return;
        if(!opciones)return;
        
        guardarProblema();
    });
});


function guardarProblema() {
    //const formData = new FormData(form);
    const pregunta = document.getElementById("pregunta").value.trim();
    const respuesta = document.getElementById("respuesta").value;
    const explicacion = document.getElementById("explicacion").value.trim();
    const tipo = document.querySelector('input[name="tipo"]').value;

    // Obtener todas las opciones (porque hay múltiples)
    const opciones = Array.from(document.querySelectorAll('textarea[name="opciones[]"]'))
        .map(textarea => textarea.value.trim())
        .join('~');


    const formData = {
        action: "agregarProblema",
        pregunta: pregunta,
        respuesta: respuesta,
        explicacion: explicacion,
        tipo: tipo,
        opciones: opciones,
        id_modulo: idModulo,
    };
    console.log(BASE_URL + 'controller/moduleController.php');
    console.log(formData);

    fetch(BASE_URL + "controller/moduloController.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(formData)
    })
   .then(response => {
        // Check if the response was successful (HTTP status 200-299)
        if (!response.ok) {
            // If not successful, try to read the response as text
            // because it might not be valid JSON
            return response.text().then(text => {
                throw new Error(`Server responded with status ${response.status}: ${text}`);
            });
        }
        // If successful, proceed to parse as JSON
        return response.json();
    })
    .then(data => {
        console.log(data);
        alert(data.message);
    })
    .catch(error => {
        console.error("Error en la solicitud:", error);
        // Display a more specific error if available, otherwise the generic one
        alert("Error al enviar los datos: " + error.message || "Unknown error");
    });
}
