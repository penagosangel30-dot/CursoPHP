<?php
// controllers/EmpresaController.php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\EmpresaModel;
use PDOException;

class EmpresaController {
    // Lista blanca: solo se aceptan municipios de la región de Girardot
    private const MUNICIPIOS = [
        'Girardot', 'Flandes', 'Ricaurte', 'Nilo', 'Tocaima',
        'Agua de Dios', 'Nariño', 'Guataquí', 'Jerusalén',
    ];

    private EmpresaModel $model;

    public function __construct() {
        $this->model = new EmpresaModel();
    }

    // Muestra el formulario y la lista de empresas registradas
    public function mostrarFormulario(array $errores = [], array $datos = []): void {
        $municipios = self::MUNICIPIOS;
        $empresas = $this->model->listar();
        $registroExitoso = ($_GET['registro'] ?? '') === 'ok';

        require __DIR__ . '/../views/empresas/formulario.php';
    }

    // Recibe el formulario, lo valida y guarda la empresa
    public function registrar(): void {
        // Datos tal como llegan del formulario
        $datos = [
            'nit' => $this->leerCampo('nit'),
            'razon_social' => $this->leerCampo('razon_social'),
            'email' => $this->leerCampo('email'),
            'telefono' => $this->leerCampo('telefono'),
            'municipio' => $this->leerCampo('municipio'),
            'numero_empleados' => $this->leerCampo('numero_empleados'),
        ];

        // Segundo filtro: validación del lado del servidor con filter_var
        $errores = [];

        $nit = filter_var($datos['nit'], FILTER_VALIDATE_REGEXP, [
            'options' => ['regexp' => '/^\d{9}-\d$/'],
        ]);
        if ($nit === false) {
            $errores[] = 'El NIT debe tener el formato 900123456-7.';
        }

        $razonSocial = filter_var($datos['razon_social'], FILTER_VALIDATE_REGEXP, [
            'options' => ['regexp' => '/^[\p{L}\p{N} .,&\-]{3,150}$/u'],
        ]);
        if ($razonSocial === false) {
            $errores[] = 'La razón social debe tener entre 3 y 150 caracteres, sin símbolos especiales.';
        }

        $email = filter_var($datos['email'], FILTER_VALIDATE_EMAIL);
        if ($email === false || strlen($email) > 150) {
            $errores[] = 'El correo electrónico no es válido.';
        }

        $telefono = filter_var($datos['telefono'], FILTER_VALIDATE_REGEXP, [
            'options' => ['regexp' => '/^\d{10}$/'],
        ]);
        if ($telefono === false) {
            $errores[] = 'El teléfono debe tener 10 dígitos.';
        }

        if (!in_array($datos['municipio'], self::MUNICIPIOS, true)) {
            $errores[] = 'Seleccione un municipio de la región de Girardot.';
        }

        $empleados = filter_var($datos['numero_empleados'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 100000],
        ]);
        if ($empleados === false) {
            $errores[] = 'El número de empleados debe ser un número entero entre 1 y 100.000.';
        }

        if ($errores === [] && $this->model->existeNit($nit)) {
            $errores[] = 'Ya existe una empresa registrada con ese NIT.';
        }

        if ($errores !== []) {
            $this->mostrarFormulario($errores, $datos);
            return;
        }

        // Persistencia en el modelo
        try {
            $this->model->registrar([
                'nit' => $nit,
                'razon_social' => $razonSocial,
                'email' => $email,
                'telefono' => $telefono,
                'municipio' => $datos['municipio'],
                'numero_empleados' => $empleados,
            ]);
        } catch (PDOException $e) {
            $this->mostrarFormulario([$e->getMessage()], $datos);
            return;
        }

        // Redirige para que al recargar la página no se registre dos veces
        header('Location: index.php?action=empresas&registro=ok');
        exit;
    }

    // Lee un campo de $_POST como texto (si llega otra cosa, devuelve vacío)
    private function leerCampo(string $nombre): string {
        $valor = $_POST[$nombre] ?? '';

        return is_string($valor) ? trim($valor) : '';
    }
}
