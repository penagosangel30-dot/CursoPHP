<?php
declare(strict_types=1);
/**
 * ARCHIVO: models/model.php
 * DESCRIPCIÓN: Modelo encargado de validar y retornar las rutas de los módulos
 */
class EnlacesPaginas
{
    /**
     * Valida el parámetro enviado por el controlador contra la Lista Blanca
     */
    public static function enlacesPaginasModel(string $enlacesModel): string
    {
        return match ($enlacesModel) {
            "nosotros", "servicios", "contactenos" => "views/modules/" . $enlacesModel . ".php",
            "index" => "views/modules/inicio.php",
            default => "views/modules/inicio.php", // Lista blanca por defecto
        };
    }
}
