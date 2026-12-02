<?php
// ============================================================
// PROGRAMACIÓN ORIENTADA A OBJETOS (POO)
// Archivo: poo.php
// ============================================================

// 1. Declaración de la Clase (Modelo / Plantilla)
class Automovil {

    // Propiedades: Características de la entidad
    public $marca;
    public $modelo;

    // Método: Algoritmo interno que opera con las propiedades
    public function mostrar() {
        echo "<p>Hola, soy un $this->marca modelo $this->modelo</p>";
    }
}


// 2. Instanciación del Primer Objeto (Toyota Corolla)
$a = new Automovil();
$a->marca = "Toyota";
$a->modelo = "Corolla";
$a->mostrar();

// 3. Instanciación del Segundo Objeto (Hyundai Accent Vision)
$b = new Automovil();
$b->marca = "Hyundai";
$b->modelo = "Accent Vision";
$b->mostrar();

// 4. Instanciación de un Tercer Objeto (Demostración de Abstracción)
$c = new Automovil();
$c->marca = "Mazda";
$c->modelo = "Mazda 2";
$c->mostrar();
?>
