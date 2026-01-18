function validarFormulario() {
    const nombre = document.getElementById("nombre").value.trim();
    const whatsapp = document.getElementById("whatsapp").value.trim();
    const email = document.getElementById("email").value.trim();

    if (nombre === "") {
        alert("❌ Por favor ingresa tu nombre");
        return false;
    }

    if (whatsapp === "" || isNaN(whatsapp) || whatsapp.length < 10) {
        alert("❌ Ingresa un teléfono válido (mínimo 10 dígitos)");
        return false;
    }

    if (email === "") {
        alert("❌ Ingresa tu correo electrónico");
        return false;
    }

    return true; // Envía el formulario
}
