<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\ProductoModel;

class ProductoController
{
    //Metodo para registrar productos con proveedores relacion N:M
    public function registrarProductoController(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            //captura de uno a muchos:
            $datosProducto = [
                'codigo'       => trim((string) filter_input(INPUT_POST, 'codigo', FILTER_UNSAFE_RAW)),
                'nombre'       => trim((string) filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW)),
                'precio'       => filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT),
                'stock'        => filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]]),
                'categoria_id' => filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            ];
            //Captura de Muchos a muchos
            $proveedoresIds = $this->proveedoresSeleccionados();

            if ($this->validarProducto($datosProducto) !== null) {
                header('Location: index.php?action=producto_registrar&msg=invalido');
                exit;
            }

            $success = ProductoModel::registrarProductoProveedoresModel($datosProducto, $proveedoresIds);
            if ($success) {
                header('Location: index.php?action=producto_registrar&msg=ok');
                exit;
            }

            header('Location: index.php?action=producto_registrar&msg=error');
            exit;
        }
    }

    //Metodo para listar los Productos con Proveedores
    public function listarProductosConProveedoresController(): array
    {
        return ProductoModel::obtenerTodosProductosConProveedoresModel();
    }

    //Metodo para actualizar el producto con los proveedores y categorias
    public function actualizarProductoController(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datosProducto = [
                'id'           => filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]),
                'categoria_id' => filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]),
                'codigo'       => trim((string) filter_input(INPUT_POST, 'codigo', FILTER_UNSAFE_RAW)),
                'nombre'       => trim((string) filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW)),
                'precio'       => filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT),
                'stock'        => filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]])
            ];

            $proveedoresIds = $this->proveedoresSeleccionados();

            // El producto debe existir y estar activo (evita manipular el campo oculto "id")
            if (!is_int($datosProducto['id']) || ProductoModel::obtenerProductoPorIdModel($datosProducto['id']) === false) {
                header('Location: index.php?action=producto_listado&msg=error');
                exit;
            }

            if ($this->validarProducto($datosProducto) !== null) {
                header('Location: index.php?action=producto_editar&id=' . $datosProducto['id'] . '&msg=invalido');
                exit;
            }

            $success = ProductoModel::actualizarProductosConProveedoresModel($datosProducto, $proveedoresIds);

            if ($success) {
                header('Location: index.php?action=producto_listado&msg=updated');
                exit;
            }

            header('Location: index.php?action=producto_listado&msg=error');
            exit;
        }
    }

    //Metodo para obtener el producto con su ID
    public function obtenerProductoPorIdController(int $id): array|false
    {

        return ProductoModel::obtenerProductoPorIdModel($id);
    }

    //Metodo para obtener proveedores asignados a un producto
    public function obtenerProveedoresAsignadosController(int $id): array
    {

        return ProductoModel::obtenerProveedoresAsignadosModel($id);
    }

    //Metodo para obtener las categorias de los productos
    public function obtenerCategoriasController(): array
    {
        $categoriaModel = new CategoriaModel();
        return $categoriaModel->obtenerCategoriasModel();
    }

    //Metodo para Eliminar el producto soft delete
    public function eliminarProductoController(int $id ): bool {

        return ProductoModel::eliminarProductoModel($id);
    }

    // Checkboxes proveedores[]: llegan como arreglo en $_POST. Se dejan solo enteros positivos sin repetir
    // (un id repetido violaría la clave primaria compuesta de la tabla pivote).
    private function proveedoresSeleccionados(): array
    {
        $valores = $_POST['proveedores'] ?? [];
        if (!is_array($valores)) {
            $valores = [$valores];
        }

        $ids = [];
        foreach ($valores as $valor) {
            if (is_string($valor) && ctype_digit($valor) && (int) $valor > 0) {
                $ids[] = (int) $valor;
            }
        }

        return array_values(array_unique($ids));
    }

    // Validación del lado del servidor (las restricciones HTML se pueden saltar)
    private function validarProducto(array $datos): ?string
    {
        if (!is_int($datos['categoria_id'])) {
            return 'categoria';
        }
        if ($datos['codigo'] === '' || mb_strlen($datos['codigo']) > 50) {
            return 'codigo';
        }
        if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 150) {
            return 'nombre';
        }
        if (!is_float($datos['precio']) || $datos['precio'] < 0 || $datos['precio'] > 99999999.99) {
            return 'precio';
        }
        if (!is_int($datos['stock'])) {
            return 'stock';
        }
        return null;
    }
}
