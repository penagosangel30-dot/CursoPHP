/* ==========================================================
   Scripts cliente - Sistema Web MVC ADSO
   Validación básica de formularios en el navegador.
   (El procesamiento en el servidor se implementará en las siguientes guías.)
   ========================================================== */

'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const formularios = document.querySelectorAll('.formulario');

    formularios.forEach((formulario) => {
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
                mensaje.textContent = 'Datos válidos. El envío al servidor se implementará en la siguiente guía.';
                mensaje.className = 'mensaje-formulario ok';
                formulario.reset();
            } else {
                mensaje.textContent = 'Revise los campos marcados en rojo.';
                mensaje.className = 'mensaje-formulario error';
            }
        });
    });
});
