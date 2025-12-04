// Validar formularios antes de enviar
function validarFormulario(form) {
    let inputs = form.querySelectorAll("input[required], select[required]");
    for (let input of inputs) {
        if (input.value.trim() === "") {
            alert("Por favor completa todos los campos obligatorios.");
            input.focus();
            return false;
        }
    }

    // Validar contraseñas coinciden
    let password = form.querySelector("input[name='password']");
    let confirm = form.querySelector("input[name='confirm_password']");
    if (password && confirm && password.value !== confirm.value) {
        alert("Las contraseñas no coinciden.");
        confirm.focus();
        return false;
    }

    return true;
}

// Confirmación antes de eliminar
function confirmarEliminar() {
    return confirm("¿Estás seguro de eliminar este registro?");
}

// Asociar validación a todos los formularios
document.addEventListener("DOMContentLoaded", function() {
    let forms = document.querySelectorAll("form");
    forms.forEach(form => {
        form.onsubmit = function() {
            return validarFormulario(this);
        };
    });

    // Confirmación a links con clase eliminar
    let linksEliminar = document.querySelectorAll(".eliminar");
    linksEliminar.forEach(link => {
        link.onclick = function() {
            return confirmarEliminar();
        };
    });
});
