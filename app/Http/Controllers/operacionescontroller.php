<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class operacionescontroller extends Controller
{
    private function mostrar($titulo, $res) {
        return view('resultado', ['titulo' => $titulo, 'resultado' => $res]);
    }
    public function sumar($n1, $n2) { return $this->mostrar("Suma", $n1 + $n2); }
    public function restar($n1, $n2) { return $this->mostrar("Resta", $n1 - $n2); }
    public function multiplicar($n1, $n2) { return $this->mostrar("Multiplicación", $n1 * $n2); }
    public function dividir($n1, $n2) { 
        $res = ($n2 != 0) ? $n1 / $n2 : "Error: División por cero";
        return $this->mostrar("División", $res); 
    }
    // Áreas
    public function cuadrado($a) { return $this->mostrar("Área Cuadrado", $a ** 2); }
    public function rectangulo($b, $a) { return $this->mostrar("Área Rectángulo", $b * $a); }
    public function triangulo($b, $h) { return $this->mostrar("Área Triángulo", ($b * $h) / 2); }
    public function circulo($r) { return $this->mostrar("Área Círculo", pi() * ($r ** 2)); }
    public function trapecio($b, $a, $h) { return $this->mostrar("Área Trapecio", (($b + $a) * $h) / 2); }
    // Fórmula Cuadrática: 
    public function cuadratica($a, $b, $c) {
        $disc = ($b ** 2) - (4 * $a * $c);
        if ($disc < 0) return $this->mostrar("Cuadrática", "No hay soluciones reales");
        if ($a == 0) return $this->mostrar("Cuadrática", "A no puede ser 0");

        $x1 = (-$b + sqrt($disc)) / (2 * $a);
        $x2 = (-$b - sqrt($disc)) / (2 * $a);
        return $this->mostrar("Fórmula Cuadrática", "x1 = $x1, x2 = $x2");
    }
}

