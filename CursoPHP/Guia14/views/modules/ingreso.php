<?php

// Desde la Guía 12 el ingreso real se hace en el módulo "login".
// Se conserva la ruta "ingreso" (lista blanca) y se redirige al login.
header('Location: index.php?action=login');
exit();
