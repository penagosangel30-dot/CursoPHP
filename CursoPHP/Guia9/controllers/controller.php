<?php
declare(strict_types=1);

/**
 * ARCHIVO: controllers/controller.php
 * DESCRIPCION: Controlador para gestionar la plantilla y las peticiones de navegacion
 */
class MVCController
{
    /**
     * Llama a la plantilla principal de la aplicacion
     */
    public function plantilla(): void
    {
        include "views/template.php";
    }

    /**
     * Captura la variable GET 'action' y gestiona la respuesta mediante el Modelo
     */
    public function enlacesPaginasController(): void
    {
        // Verificamos si la variable 'action' viene con informacion mediante isset()
        // is_string() evita un error fatal si alguien envía ?action[]=x
        if (isset($_GET["action"]) && is_string($_GET["action"])) {
            $enlacesController = $_GET["action"];
        } else {
            $enlacesController = "index";
        }

        // Conexion con la clase y método del Modelo (EnlacesPaginas::enlacesPaginasModel)
        $respuesta = EnlacesPaginas::enlacesPaginasModel($enlacesController);

        // Incluimos el archivo del modulo retornado por el modelo
        include $respuesta;
    }
}
