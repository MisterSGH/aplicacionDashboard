const form = document.getElementById('loginForm');
const username = document.getElementById('username');
const password = document.getElementById('passwordLogin');
const successMessage = document.getElementById('successMessage');

// Validación en tiempo real
username.addEventListener('blur', validarUsername);
password.addEventListener('blur', validarPassword);


// Validar nombre
function validarUsername() {
    const valor = username.value.trim();
    const error = document.getElementById('usernameError');

    if (valor.length < 3) {
        mostrarError(username, error, 'El usuario debe tener al menos 3 caracteres');
        return false;
    }

    ocultarError(username, error);
    return true;
}

// Validar contraseña
function validarPassword() {
    const valor = password.value.trim();
    const error = document.getElementById('passwordLoginError');

    if (valor.length < 1) {
        mostrarError(password, error, 'Contraseña incorrecta');
        return false;
    }

    ocultarError(password, error);
    return true;
}


// Mostrar error
function mostrarError(input, errorElement, mensaje) {
    input.classList.add('invalid');
    input.classList.remove('valid');
    errorElement.textContent = mensaje;
    errorElement.classList.add('show');
}

// Ocultar error
function ocultarError(input, errorElement) {
    input.classList.remove('invalid');
    input.classList.add('valid');
    errorElement.classList.remove('show');
}



// Validar formulario completo
form.addEventListener('submit', function(e) {
    e.preventDefault();

    // Ocultar mensajes antes de validar
    successMessage.style.display = 'none';

    const usuarioValido = validarUsername();
    const passwordValida = validarPassword();

    if (usuarioValido && passwordValida) {
        successMessage.style.display = 'block';

        setTimeout(() => {
            form.submit(); // Ahora sí se envía a PHP
        }, 2000);
    }
});
