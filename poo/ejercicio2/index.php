<?php
include 'clases/Cuenta.php';

$mensaje = '';
$cuenta = null;

// Paso 1: Crear cuenta
if (isset($_POST['accion']) && $_POST['accion'] === 'crear') {
    $cuenta = new Cuenta(
        $_POST['numeroCuenta'],
        $_POST['nombreTitular'],
        (float)$_POST['saldo'],
        $_POST['tipoCuenta']
    );
    $mensaje = "Cuenta creada correctamente.";
}

// Paso 2: Operar con cuenta existente (reconstruida desde campos ocultos, sin sesión)
if (isset($_POST['accion']) && in_array($_POST['accion'], ['ingresar', 'retirar', 'pagar', 'transferir'])) {
    $cuenta = new Cuenta(
        $_POST['numeroCuenta'],
        $_POST['nombreTitular'],
        (float)$_POST['saldo'],
        $_POST['tipoCuenta']
    );

    $monto = (float)$_POST['monto'];

    switch ($_POST['accion']) {
        case 'ingresar':
            if ($cuenta->ingresarDinero($monto)) {
                $mensaje = "Se ingresaron $" . number_format($monto, 0, ',', '.') . " correctamente.";
            } else {
                $mensaje = "Monto inválido para ingresar.";
            }
            break;
        case 'retirar':
            if ($cuenta->retirarDinero($monto)) {
                $mensaje = "Se retiraron $" . number_format($monto, 0, ',', '.') . " correctamente.";
            } else {
                $mensaje = "Saldo insuficiente o monto inválido.";
            }
            break;
        case 'pagar':
            if ($cuenta->pagarFactura($monto)) {
                $mensaje = "Factura pagada por $" . number_format($monto, 0, ',', '.') . ".";
            } else {
                $mensaje = "Saldo insuficiente para pagar la factura.";
            }
            break;
        case 'transferir':
            $destino = $_POST['cuentaDestino'] ?? '';
            if ($cuenta->transferir($monto, $destino)) {
                $mensaje = "Se transfirieron $" . number_format($monto, 0, ',', '.') . " a la cuenta {$destino}.";
            } else {
                $mensaje = "Saldo insuficiente o monto inválido para transferir.";
            }
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2 - Cuenta Bancaria (POO)</title>
</head>
<body>
    <h2>Cuenta Bancaria</h2>

    <?php if ($mensaje): ?>
        <p style="color:green;"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <?php if (!$cuenta): ?>
        <!-- Formulario para crear cuenta -->
        <h3>Crear cuenta</h3>
        <form method="post">
            <input type="hidden" name="accion" value="crear">
            <label>Número de cuenta:</label>
            <input type="text" name="numeroCuenta" required><br><br>
            <label>Nombre del titular:</label>
            <input type="text" name="nombreTitular" required><br><br>
            <label>Saldo inicial:</label>
            <input type="number" name="saldo" step="0.01" min="0" required><br><br>
            <label>Tipo de cuenta:</label>
            <select name="tipoCuenta">
                <option value="Ahorros">Ahorros</option>
                <option value="Corriente">Corriente</option>
            </select><br><br>
            <input type="submit" value="Crear cuenta">
        </form>
    <?php else: ?>
        <!-- Mostrar datos de la cuenta y formulario de operaciones -->
        <h3>Datos de la cuenta</h3>
        <p>
            <strong>Número:</strong> <?php echo htmlspecialchars($cuenta->getNumeroCuenta()); ?><br>
            <strong>Titular:</strong> <?php echo htmlspecialchars($cuenta->getNombreTitular()); ?><br>
            <strong>Tipo:</strong> <?php echo htmlspecialchars($cuenta->getTipoCuenta()); ?><br>
            <strong>Saldo actual:</strong> $<?php echo number_format($cuenta->getSaldo(), 0, ',', '.'); ?>
        </p>

        <h3>Realizar operación</h3>
        <form method="post">
            <input type="hidden" name="numeroCuenta" value="<?php echo htmlspecialchars($cuenta->getNumeroCuenta()); ?>">
            <input type="hidden" name="nombreTitular" value="<?php echo htmlspecialchars($cuenta->getNombreTitular()); ?>">
            <input type="hidden" name="saldo" value="<?php echo $cuenta->getSaldo(); ?>">
            <input type="hidden" name="tipoCuenta" value="<?php echo htmlspecialchars($cuenta->getTipoCuenta()); ?>">

            <label>Acción:</label>
            <select name="accion" required>
                <option value="ingresar">Ingresar dinero</option>
                <option value="retirar">Retirar dinero</option>
                <option value="pagar">Pagar factura</option>
                <option value="transferir">Transferir a otro usuario</option>
            </select><br><br>
            <label>Monto:</label>
            <input type="number" name="monto" step="0.01" min="0" required><br><br>
            <label>Cuenta destino (solo transferencia):</label>
            <input type="text" name="cuentaDestino" placeholder="Número de cuenta destino"><br><br>
            <input type="submit" value="Ejecutar">
        </form>
        <br>
        <a href="index.php">Crear otra cuenta</a>
    <?php endif; ?>
</body>
</html>
