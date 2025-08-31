// view/login/register_script.js
document.addEventListener("DOMContentLoaded", function () {
    const registerButton = document.getElementById("registerButton");

    registerButton.addEventListener("click", function () {
        registerUser();
    });
});

// **Función principal: Ejecuta validaciones, verifica duplicados y registra el usuario**
function registerUser() {
    const errorMessages = document.getElementById("errorMessages");
    errorMessages.innerHTML = "";
    errorMessages.style.display = "none";

    // 1. Validar el formulario antes de enviar
    if (!validateForm()) return;

    // 2. Obtener datos del formulario
    const formData = {
        first_name: document.getElementById("first_name").value.trim(),
        last_name: document.getElementById("last_name").value.trim(),
        username: document.getElementById("username").value.trim(),
        email: document.getElementById("email").value.trim(),
        password: document.getElementById("password").value
    };

    console.log("JSON a enviar para verificación de usuario:", JSON.stringify({ action: "checkUser", username: formData.username }, null, 2));

    // 3. Verificar si el usuario ya existe
    checkUserExists(formData.username)
        .then(exists => {
            if (exists) {
                errorMessages.innerHTML = "<p>El nombre de usuario ya está registrado.</p>";
                errorMessages.style.display = "block";
            } else {
                const requestData = { 
                    action: "register",
                    first_name : formData.first_name,
                    last_name : formData.last_name,
                    username : formData.username,
                    email : formData.email,
                    password : formData.password,
                 };
                
                console.log("JSON a enviar para registro de usuario:", JSON.stringify(requestData, null, 2));

                // 4. Registrar usuario si no existe duplicado
                fetch(BASE_URL + "controller/userController.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(requestData)
                })
                .then(response => response.json())
                .then(data => {
                    console.log("Respuesta del servidor (Registro):", data);

                    if (data.success) {
                        alert("Registro exitoso");
                        window.location.href = BASE_URL + "view/login/login.php";
                    } else {
                        errorMessages.innerHTML = `<p>${data.message}</p>`;
                        errorMessages.style.display = "block";
                    }
                })
                .catch(error => {
                    console.error("Error en la solicitud:", error);
                    errorMessages.innerHTML = "<p>Error en el servidor. Intenta de nuevo.</p>";
                    errorMessages.style.display = "block";
                });
            }
        })
        .catch(error => {
            console.error("Error en la verificación:", error);
            errorMessages.innerHTML = "<p>Error en la verificación del usuario.</p>";
            errorMessages.style.display = "block";
        });
}

// **Función para verificar si el usuario ya existe en la base de datos**
function checkUserExists(username) {
    const requestData = { action: "checkUser", username };

    console.log("JSON a enviar para verificar existencia:", JSON.stringify(requestData, null, 2));

    return fetch(BASE_URL + "controller/userController.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(requestData)
    })
    .then(response => response.json())
    .then(data => {
        console.log("Respuesta del servidor (Verificación de usuario):", data);
        return data.exists; // Devuelve true si el usuario existe
    })
    .catch(error => {
        console.error("Error en la solicitud:", error);
        return false;
    });
}

// **Función para validar los campos del formulario**
function validateForm() {
    const firstName = document.getElementById("first_name").value.trim();
    const lastName = document.getElementById("last_name").value.trim();
    const username = document.getElementById("username").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm_password").value;

    // Expresiones regulares
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const usernameRegex = /^[a-zA-Z0-9_]{3,}$/;
    const passwordRegex = /^[A-Za-z0-9!@#$%^&*()_+]{6,}$/;

    // Contenedor de errores
    const errorMessages = document.getElementById("errorMessages");
    let errorText = "";

    // Validaciones
    if (firstName.length < 3 || lastName.length < 3) {
        errorText += "<p>El nombre y apellido deben tener al menos 3 caracteres.</p>";
    }
    if (!usernameRegex.test(username)) {
        errorText += "<p>El usuario debe tener al menos 3 caracteres y solo puede contener letras, números y guiones bajos.</p>";
    }
    if (!emailRegex.test(email)) {
        errorText += "<p>El correo no tiene un formato válido.</p>";
    }
    if (!passwordRegex.test(password)) {
        errorText += "<p>La contraseña debe tener al menos 6 caracteres y no puede contener espacios.</p>";
    }
    if (password !== confirmPassword) {
        errorText += "<p>Las contraseñas no coinciden.</p>";
    }

    // Mostrar errores si existen
    if (errorText) {
        errorMessages.innerHTML = errorText;
        errorMessages.style.display = "block";
        return false;
    }

    return true; // Validación exitosa
}
