/* ==========================================================
   Scripts cliente - Sistema Web MVC ADSO
   Validación en el navegador de los formularios de demostración
   (marcados con data-demo). El formulario de Registro NO se intercepta:
   se envía por POST al servidor (Front Controller) para guardarse en la BD.
   ========================================================== */

'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const formulariosDemo = document.querySelectorAll('form[data-demo]');

    formulariosDemo.forEach((formulario) => {
        formulario.addEventListener('submit', (evento) => {
            evento.preventDefault();

            const mensaje = formulario.querySelector('.mensaje-formulario');
            const campos = formulario.querySelectorAll('input, textarea');
            let esValido = true;

            campos.forEach((campo) => {
                campo.value = campo.value.trim();
                const valido = campo.checkValidity();
                campo.classList.toggle('campo-invalido', !valido);
                if (!valido) {
                    esValido = false;
                }
            });

            if (!mensaje) {
                return;
            }

            if (esValido) {
                mensaje.textContent = 'Datos válidos. Este módulo se conectará al servidor en las siguientes guías.';
                mensaje.className = 'mensaje-formulario ok';
                formulario.reset();
            } else {
                mensaje.textContent = 'Revise los campos marcados en rojo.';
                mensaje.className = 'mensaje-formulario error';
            }
        });
    });
});
