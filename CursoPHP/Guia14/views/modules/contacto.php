<section class="contenido-modulo">
    <h2>Contacto</h2>
    <p>Envíenos sus dudas o sugerencias sobre la plataforma.</p>

    <form class="formulario" data-demo method="post" action="index.php?action=contacto" novalidate>
        <label for="con-nombre">Nombre</label>
        <input type="text" id="con-nombre" name="nombre" required>

        <label for="con-email">Correo electrónico</label>
        <input type="email" id="con-email" name="email" required>

        <label for="con-mensaje">Mensaje</label>
        <textarea id="con-mensaje" name="mensaje" rows="4" required></textarea>

        <button type="submit">Enviar</button>
        <p class="mensaje-formulario" aria-live="polite"></p>
    </form>
</section>
