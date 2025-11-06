// Redirigir según el tipo de usuario seleccionado
function redirectToUserPage() {
    const userType = document.getElementById('userType').value;

    if (userType === "Estudiante") {
        window.location.href = "../Html/Estudiante/Inicio.html"; // Cambia esta ruta según tu estructura
    } else if (userType === "Encargado") {
        window.location.href = "../Html/Encargado/ConfirmacionEncargado.html"; // Cambia esta ruta según tu estructura
    } else {
        alert("Por favor, seleccione un tipo de usuario.");
    }
}

// Redirigir si el código de verificación es correcto
function verifyAndRedirect() {
    const validCode = "12345"; // Cambia este valor por el código que desees
    const inputCode = document.getElementById("codigo").value;

    if (inputCode === validCode) {
        window.location.href = "../../Html/Encargado/InicioEncargado.html";
    } else {
        alert("Código incorrecto. Por favor, inténtelo de nuevo.");
    }
}

// Redirigir al tablero (Dashboard)
function redirectToDashboard() {
    // Aquí puedes agregar cualquier lógica de validación que necesites antes de redirigir
    window.location.href = 'Inicio.html'; // Cambia esta ruta según tu estructura
}

// Volver a la página anterior
function goBack() {
    window.history.back();
}
