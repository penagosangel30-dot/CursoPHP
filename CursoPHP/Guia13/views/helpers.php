<?php

declare(strict_types=1);

namespace Views;

// Función helper para escapar cadenas HTML y prevenir vulnerabilidades XSS.
// @param string|null $value Cadena a desinfectar.
// @return string Cadena neutralizada segura para renderizar en HTML.

function e(?string $value): string
{
    if ($value === null) {
        return '';
    }
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
