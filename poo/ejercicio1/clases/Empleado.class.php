<?php
/**
 * Clase Empleado - Actividad 01, Ejercicio 1
 * Guía PHP - POO 01-1
 */
class Empleado {
    public $nombre;
    public $sueldo;
    public $email;
    public $fechaNacimiento;
    public $peso;
    public $altura;

    /**
     * Método inicializar: recibe todos los atributos como datos
     */
    public function inicializar($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura) {
        $this->nombre = $nombre;
        $this->sueldo = $sueldo;
        $this->email = $email;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->peso = $peso;
        $this->altura = $altura;
    }

    /**
     * Método privado: determina si debe pagar impuestos (sueldo > 2.000.000)
     * Devuelve TRUE o FALSE
     */
    private function pagaImpuestos($sueldo) {
        return $sueldo > 2000000;
    }

    /**
     * Imprime el nombre y un mensaje si debe o no pagar impuestos.
     * Llama al método privado pagaImpuestos().
     */
    public function imprimir() {
        echo "<strong>Nombre:</strong> " . htmlspecialchars($this->nombre) . "<br />";
        echo "<strong>Sueldo:</strong> $" . number_format($this->sueldo, 0, ',', '.') . "<br />";
        if ($this->pagaImpuestos($this->sueldo)) {
            echo "<strong>Impuestos:</strong> Debe pagar impuestos (sueldo supera $2.000.000).<br />";
        } else {
            echo "<strong>Impuestos:</strong> No debe pagar impuestos.<br />";
        }
    }

    /**
     * Calcula la edad con base a la fecha de nacimiento
     * y muestra si la persona puede o no votar.
     */
    public function calcularEdad() {
        $nacimiento = new DateTime($this->fechaNacimiento);
        $hoy = new DateTime();
        $edad = $hoy->diff($nacimiento)->y;

        echo "<strong>Edad:</strong> " . $edad . " años<br />";
        if ($edad >= 18) {
            echo "<strong>Votar:</strong> La persona puede votar.<br />";
        } else {
            echo "<strong>Votar:</strong> La persona no puede votar (es menor de 18 años).<br />";
        }
    }
}
?>
