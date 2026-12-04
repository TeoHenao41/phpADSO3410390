<?php
/**
 * Clase Cuenta - Actividad 01, Ejercicio 3 (con sesiones)
 * Atributos: numeroCuenta, nombreTitular, saldo, tipoCuenta
 */
class Cuenta {
    private $numeroCuenta;
    private $nombreTitular;
    private $saldo;
    private $tipoCuenta;

    public function __construct($numeroCuenta, $nombreTitular, $saldo, $tipoCuenta) {
        $this->numeroCuenta = $numeroCuenta;
        $this->nombreTitular = $nombreTitular;
        $this->saldo = $saldo;
        $this->tipoCuenta = $tipoCuenta;
    }

    public function ingresarDinero($monto) {
        if ($monto > 0) {
            $this->saldo += $monto;
            return true;
        }
        return false;
    }

    public function retirarDinero($monto) {
        if ($monto > 0 && $monto <= $this->saldo) {
            $this->saldo -= $monto;
            return true;
        }
        return false;
    }

    public function pagarFactura($monto) {
        return $this->retirarDinero($monto);
    }

    public function transferir($monto, $cuentaDestino) {
        if ($this->retirarDinero($monto)) {
            $cuentaDestino->ingresarDinero($monto);
            return true;
        }
        return false;
    }

    public function getNumeroCuenta() { return $this->numeroCuenta; }
    public function getNombreTitular() { return $this->nombreTitular; }
    public function getSaldo() { return $this->saldo; }
    public function getTipoCuenta() { return $this->tipoCuenta; }
}
?>
