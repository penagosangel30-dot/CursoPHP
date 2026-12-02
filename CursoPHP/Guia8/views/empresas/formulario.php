<?php // views/empresas/formulario.php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Empresas Clientes - Región Girardot</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 15px; }
        form { display: grid; gap: 8px; max-width: 420px; }
        label { font-weight: bold; margin-top: 6px; }
        input, select, button { padding: 7px; font-size: 1em; }
        button { margin-top: 10px; cursor: pointer; }
        .errores { color: #b00020; }
        .exito { color: #1b7f3a; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border-bottom: 1px solid #ddd; padding: 6px; text-align: left; }
    </style>
    <script>
        // Primer filtro: validación del lado del cliente (JavaScript)
        function validarEmpresa(event) {
            const f = event.target;
            const errores = [];

            if (!/^\d{9}-\d$/.test(f.nit.value.trim())) {
                errores.push('El NIT debe tener el formato 900123456-7.');
            }
            if (!/^[\p{L}\p{N} .,&\-]{3,150}$/u.test(f.razon_social.value.trim())) {
                errores.push('La razón social debe tener entre 3 y 150 caracteres, sin símbolos especiales.');
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f.email.value.trim())) {
                errores.push('El correo electrónico no es válido.');
            }
            if (!/^\d{10}$/.test(f.telefono.value.trim())) {
                errores.push('El teléfono debe tener 10 dígitos.');
            }
            if (f.municipio.value === '') {
                errores.push('Seleccione un municipio de la región de Girardot.');
            }
            const empleados = Number(f.numero_empleados.value);
            if (!Number.isInteger(empleados) || empleados < 1 || empleados > 100000) {
                errores.push('El número de empleados debe ser un número entero entre 1 y 100.000.');
            }

            const lista = document.getElementById('errores-cliente');
            lista.innerHTML = '';

            if (errores.length > 0) {
                event.preventDefault(); // Detiene el envío hacia el servidor
                errores.forEach(function (texto) {
                    const li = document.createElement('li');
                    li.textContent = texto;
                    lista.appendChild(li);
                });
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <a href="index.php">&larr; Inicio</a>
    <h1>Registro de Empresas Clientes</h1>
    <p>Región de Girardot</p>

    <?php if ($registroExitoso): ?>
        <p class="exito">Empresa registrada correctamente.</p>
    <?php endif; ?>

    <!-- Errores encontrados por el servidor (PHP) -->
    <?php if ($errores !== []): ?>
        <ul class="errores">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <!-- Errores encontrados por el navegador (JavaScript) -->
    <ul id="errores-cliente" class="errores"></ul>

    <form action="index.php?action=registrar" method="POST" onsubmit="return validarEmpresa(event)" novalidate>
        <label for="nit">NIT</label>
        <input type="text" id="nit" name="nit" placeholder="900123456-7"
               value="<?= htmlspecialchars($datos['nit'] ?? '') ?>">

        <label for="razon_social">Razón social</label>
        <input type="text" id="razon_social" name="razon_social"
               value="<?= htmlspecialchars($datos['razon_social'] ?? '') ?>">

        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($datos['email'] ?? '') ?>">

        <label for="telefono">Teléfono</label>
        <input type="text" id="telefono" name="telefono" placeholder="3001234567"
               value="<?= htmlspecialchars($datos['telefono'] ?? '') ?>">

        <label for="municipio">Municipio</label>
        <select id="municipio" name="municipio">
            <option value="">Seleccione...</option>
            <?php foreach ($municipios as $municipio): ?>
                <option value="<?= htmlspecialchars($municipio) ?>"
                    <?= ($datos['municipio'] ?? '') === $municipio ? 'selected' : '' ?>>
                    <?= htmlspecialchars($municipio) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="numero_empleados">Número de empleados</label>
        <input type="number" id="numero_empleados" name="numero_empleados" min="1"
               value="<?= htmlspecialchars($datos['numero_empleados'] ?? '') ?>">

        <button type="submit">Registrar empresa</button>
    </form>

    <h2>Empresas registradas</h2>
    <?php if ($empresas === []): ?>
        <p>Aún no hay empresas registradas.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>NIT</th>
                <th>Razón social</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Municipio</th>
                <th>Empleados</th>
            </tr>
            <?php foreach ($empresas as $empresa): ?>
                <tr>
                    <td><?= htmlspecialchars($empresa['nit']) ?></td>
                    <td><?= htmlspecialchars($empresa['razon_social']) ?></td>
                    <td><?= htmlspecialchars($empresa['email']) ?></td>
                    <td><?= htmlspecialchars($empresa['telefono']) ?></td>
                    <td><?= htmlspecialchars($empresa['municipio']) ?></td>
                    <td><?= (int) $empresa['numero_empleados'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
