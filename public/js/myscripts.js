document.addEventListener('DOMContentLoaded', function () {
    const togglePasswordBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    const loginForm = document.getElementById('secureLoginForm');
    const btnSubmit = document.getElementById('btnSubmit');
    const honeypot = document.getElementById('website_hp');

    // Alternar visibilidad de la contraseña
    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            eyeIcon.style.opacity = isPassword ? '0.5' : '1';
        });
    }

    // Validación Honeypot y estado de envío
    if (loginForm && btnSubmit) {
        loginForm.addEventListener('submit', function (e) {
            if (honeypot && honeypot.value !== '') {
                e.preventDefault();
                return false;
            }

            btnSubmit.disabled = true;
            btnSubmit.style.opacity = '0.75';
            btnSubmit.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 1rem; height: 1rem; border-width: 0.15em;"></span>
                <span>Autenticando...</span>
            `;
        });
    }
});


/*##########################################################################################*/

/*FUNCIONES DE SWEET ALERT*/
function mostrarAlertaExito(mensaje) {
    Swal.fire({
        title: '¡Éxito!',
        text: mensaje,
        icon: 'success',
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#EA580C'
    });
}

function mostrarAlertaError(mensaje) {
    Swal.fire({
        title: '¡Error!',
        text: mensaje,
        icon: 'error',
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#EA580C'
    });
}

// Manejar el clic del botón de eliminar usando delegación de eventos
function inicializarEliminarBoton(selectorClase) {
    $(document).on('click', selectorClase, function (event) {
        event.preventDefault();
        const form = $(this).closest('form');
        Swal.fire({
            title: '¿Estás seguro?',
            text: "¡No podrás revertir esto!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EA580C', // Anaranjado corporativo VENJAV TECH
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, borrar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
}
/*FIN DE FUNCIONES DE SWEET ALERT*/
