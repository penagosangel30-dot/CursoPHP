<?php

class Automovil {

    public $marca;
    public $modelo;
    public $color;
    public $velocidadInicial;

    public function mostrar() {
        echo "<p>Hola, soy un $this->marca modelo $this->modelo</p>";
    }

    public function acelerar($incremento) {
        $this->velocidadInicial += $incremento;

        echo "Nueva velocidad: " . $this->velocidadInicial . " km/h<br>";
    }

    public function frenar() {
        $this->velocidadInicial = 0;

        echo "El vehículo se ha detenido completamente.<br>";
    }
}

$a = new Automovil();

$a->marca = "Toyota";
$a->modelo = "Corolla";
$a->color = "Rojo";
$a->velocidadInicial = 50;

$a->mostrar();

echo "Color: " . $a->color . "<br>";
echo "Velocidad inicial: " . $a->velocidadInicial . " km/h<br>";

$a->acelerar(30);
$a->frenar();

?>
