// view/login/login_script.js
document.addEventListener("DOMContentLoaded", function () {
    const loginButton = document.getElementById("loginButton");
    loginButton.addEventListener("click", function () {
        loginUser();
    });
});

// **Función principal: Ejecuta validaciones y realiza el login**
function loginUser() {
    const errorMessages = document.getElementById("errorMessages");
    errorMessages.innerHTML = "";  // Limpiar mensajes de error
    errorMessages.style.display = "none";  // Ocultar el div de errores

    // 1. Validar el formulario antes de enviar
    if (!validateForm()) return;

    // 2. Obtener datos del formulario
    const formData = {
        username: document.getElementById("usuario").value.trim(),
        password: document.getElementById("password").value
    };

    console.log("JSON a enviar para login:", JSON.stringify(formData, null, 2));

    // 3. Realizar el login con fetch
    const requestData = {
        action: "login",
        username: formData.username,
        password: formData.password
    };
 
    fetch(BASE_URL + "controller/userController.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(requestData)
    })
    .then(response => response.json())
    .then(data => {
        console.log("Respuesta del servidor (Login):", data);

        if (data.success) {
            alert("Inicio de sesión exitoso");
            window.location.href = BASE_URL + "index.php"; // Redirigir al dashboard u otra página
        } else {
            showError(data.message);  // Mostrar el mensaje de error en el div
        }
    })
    .catch(error => {
        console.error("Error en la solicitud:", error);
        showError("Error en el servidor. Intenta de nuevo.");
    });
}

// **Función para validar los campos del formulario**
function validateForm() {
    const username = document.getElementById("usuario").value.trim();
    const password = document.getElementById("password").value;

    // Expresiones regulares
    const usernameRegex = /^[a-zA-Z0-9_]{3,}$/;
    const passwordRegex = /^[A-Za-z0-9!@#$%^&*()_+]{6,}$/;

    // Contenedor de errores
    const errorMessages = document.getElementById("errorMessages");
    let errorText = "";

    // Validaciones
    if (!usernameRegex.test(username)) {
        errorText += "<p>El usuario debe tener al menos 3 caracteres y solo puede contener letras, números y guiones bajos.</p>";
    }
    if (!passwordRegex.test(password)) {
        errorText += "<p>La contraseña debe tener al menos 6 caracteres y no puede contener espacios.</p>";
    }

    // Mostrar errores si existen
    if (errorText) {
        errorMessages.innerHTML = errorText;
        errorMessages.style.display = "block";
        return false;
    }

    return true; // Validación exitosa
}

// **Función para mostrar el mensaje de error**
function showError(message) {
    const errorMessages = document.getElementById("errorMessages");
    errorMessages.innerHTML = `<p>${message}</p>`;  // Incluir el mensaje de error
    errorMessages.style.display = "block";  // Mostrar el div de errores
}
