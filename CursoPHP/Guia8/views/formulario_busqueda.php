<?php // views/formulario_busqueda.php ?>
<!-- Views/formulario_busqueda.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Usuarios - ADSO SENA</title>
    <script>
        // Primer Filtro: Validación del lado del cliente (JavaScript)
        function validarFormularioCliente(event) {
            const inputId = document.getElementById('usuario_id').value.trim();
            if (inputId === '' || isNaN(inputId) || parseInt(inputId) <= 0) {
                alert('Filtro Vista (Cliente): Ingrese un ID numérico válido antes de enviar la petición.');
                event.preventDefault(); // Detiene el envío hacia el servidor
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <h2>Módulo de Consulta - Arquitectura MVC</h2>
    <form action="index.php?action=buscar" method="POST" onsubmit="return validarFormularioCliente(event)">
        <label for="usuario_id">Código de Usuario:</label>
        <input type="number" id="usuario_id" name="usuario_id" required>
        <button type="submit">Consultar en Servidor</button>
    </form>
</body>
</html>
