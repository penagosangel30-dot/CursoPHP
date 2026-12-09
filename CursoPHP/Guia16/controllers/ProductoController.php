<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\ProductoModel;

class ProductoController {

    // El formulario de productos necesita datos de OTRO modelo: las categorías (tabla padre)
    public function mostrarFormularioCrear(): array {
        $categoriaModel = new CategoriaModel();
        return $categoriaModel->obtenerCategoriasModel();
    }

    public function registrarProductoController(): void {

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'])) {

            $datos = [
                'categoria_id' => filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]),
                'codigo'       => trim((string) filter_input(INPUT_POST, 'codigo', FILTER_UNSAFE_RAW)),
                'nombre'       => trim((string) filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW)),
                'precio'       => filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT),
                'stock'        => filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]]),
            ];

            $error = $this->validarProducto($datos);
            if ($error !== null) {
                echo '<div class="alerta alerta-error">' . $error . '</div>';
                return;
            }

            $productoModel = new ProductoModel();
            $success = $productoModel->registrarProductoModel('productos', $datos);

            if ($success) {
                header('Location: index.php?action=productos&msg=creado');
                exit;
            }

            echo '<div class="alerta alerta-error">
                    Error al registrar el producto. Verifique que el código no esté repetido y que la categoría exista.
                  </div>';
        }
    }

    public function listarProductosConCategoriasController(): array {
        $productoModel = new ProductoModel();
        return $productoModel->listarProductosConCategoriasModel();
    }

    // Validación del lado del servidor (las restricciones HTML se pueden saltar)
    private function validarProducto(array $datos): ?string {
        if (!is_int($datos['categoria_id'])) {
            return 'Seleccione una categoría válida.';
        }
        if ($datos['codigo'] === '' || mb_strlen($datos['codigo']) > 50) {
            return 'El código es obligatorio (máximo 50 caracteres).';
        }
        if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 150) {
            return 'El nombre del producto es obligatorio (máximo 150 caracteres).';
        }
        if (!is_float($datos['precio']) || $datos['precio'] < 0 || $datos['precio'] > 99999999.99) {
            return 'El precio debe ser un número mayor o igual a 0.';
        }
        if (!is_int($datos['stock'])) {
            return 'El stock debe ser un número entero mayor o igual a 0.';
        }
        return null;
    }

}
