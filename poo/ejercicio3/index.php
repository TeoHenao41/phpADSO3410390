<?php
session_start();
include 'clases/Cuenta.php';

// Inicializar el vector de cuentas dentro de la sesión
if (!isset($_SESSION['cuentas'])) {
    $_SESSION['cuentas'] = [];
}

$mensaje = '';
$cuentas = &$_SESSION['cuentas']; // referencia para modificar el vector de la sesión

// Procesar acciones
if (isset($_POST['accion'])) {
    switch ($_POST['accion']) {
        case 'crear':
            $numero = $_POST['numeroCuenta'];
            $existe = false;
            foreach ($cuentas as $c) {
                if ($c->getNumeroCuenta() === $numero) {
                    $existe = true;
                    break;
                }
            }
            if ($existe) {
                $mensaje = "Ya existe una cuenta con ese número.";
            } else {
                $cuentas[] = new Cuenta(
                    $numero,
                    $_POST['nombreTitular'],
                    (float)$_POST['saldo'],
                    $_POST['tipoCuenta']
                );
                $mensaje = "Cuenta creada correctamente.";
            }
            break;

        case 'ingresar':
        case 'retirar':
        case 'pagar':
        case 'transferir':
            $numero = $_POST['numeroCuenta'];
            $cuentaObj = null;
            foreach ($cuentas as $c) {
                if ($c->getNumeroCuenta() === $numero) {
                    $cuentaObj = $c;
                    break;
                }
            }
            if (!$cuentaObj) {
                $mensaje = "Cuenta no encontrada.";
            } else {
                $monto = (float)$_POST['monto'];
                switch ($_POST['accion']) {
                    case 'ingresar':
                        if ($cuentaObj->ingresarDinero($monto)) {
                            $mensaje = "Ingreso realizado. Nuevo saldo: $" . number_format($cuentaObj->getSaldo(), 0, ',', '.');
                        } else {
                            $mensaje = "Monto inválido.";
                        }
                        break;
                    case 'retirar':
                        if ($cuentaObj->retirarDinero($monto)) {
                            $mensaje = "Retiro realizado. Nuevo saldo: $" . number_format($cuentaObj->getSaldo(), 0, ',', '.');
                        } else {
                            $mensaje = "Saldo insuficiente.";
                        }
                        break;
                    case 'pagar':
                        if ($cuentaObj->pagarFactura($monto)) {
                            $mensaje = "Factura pagada. Nuevo saldo: $" . number_format($cuentaObj->getSaldo(), 0, ',', '.');
                        } else {
                            $mensaje = "Saldo insuficiente.";
                        }
                        break;
                    case 'transferir':
                        $destinoNumero = $_POST['cuentaDestino'];
                        $destinoObj = null;
                        foreach ($cuentas as $c) {
                            if ($c->getNumeroCuenta() === $destinoNumero) {
                                $destinoObj = $c;
                                break;
                            }
                        }
                        if (!$destinoObj) {
                            $mensaje = "Cuenta destino no encontrada.";
                        } else {
                            if ($cuentaObj->transferir($monto, $destinoObj)) {
                                $mensaje = "Transferencia de $" . number_format($monto, 0, ',', '.') . " realizada a la cuenta {$destinoNumero}.";
                            } else {
                                $mensaje = "Saldo insuficiente para transferir.";
                            }
                        }
                        break;
                }
            }
            break;

        case 'eliminar':
            $numero = $_POST['numeroCuenta'];
            foreach ($cuentas as $i => $c) {
                if ($c->getNumeroCuenta() === $numero) {
                    unset($cuentas[$i]);
                    $cuentas = array_values($cuentas);
                    $mensaje = "Cuenta eliminada.";
                    break;
                }
            }
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3 - Cuentas con Sesión (POO)</title>
</head>
<body>
    <h2>Gestión de Cuentas Bancarias (con Sesión)</h2>

    <?php if ($mensaje): ?>
        <p style="color:green;"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <h3>Crear cuenta nueva</h3>
    <form method="post">
        <input type="hidden" name="accion" value="crear">
        <label>Número de cuenta:</label>
        <input type="text" name="numeroCuenta" required>
        <label>Nombre del titular:</label>
        <input type="text" name="nombreTitular" required>
        <label>Saldo inicial:</label>
        <input type="number" name="saldo" step="0.01" min="0" required>
        <label>Tipo de cuenta:</label>
        <select name="tipoCuenta">
            <option value="Ahorros">Ahorros</option>
            <option value="Corriente">Corriente</option>
        </select>
        <input type="submit" value="Crear cuenta">
    </form>

    <hr>

    <h3>Cuentas registradas</h3>
    <?php if (empty($cuentas)): ?>
        <p>No hay cuentas creadas.</p>
    <?php else: ?>
        <table border="1" cellpadding="5">
            <tr>
                <th>Número</th>
                <th>Titular</th>
                <th>Tipo</th>
                <th>Saldo</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($cuentas as $c): ?>
                <tr>
                    <td><?php echo htmlspecialchars($c->getNumeroCuenta()); ?></td>
                    <td><?php echo htmlspecialchars($c->getNombreTitular()); ?></td>
                    <td><?php echo htmlspecialchars($c->getTipoCuenta()); ?></td>
                    <td>$<?php echo number_format($c->getSaldo(), 0, ',', '.'); ?></td>
                    <td>
                        <form method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar esta cuenta?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="numeroCuenta" value="<?php echo htmlspecialchars($c->getNumeroCuenta()); ?>">
                            <input type="submit" value="Eliminar" style="color:red;">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <hr>

    <h3>Realizar operación en una cuenta</h3>
    <form method="post">
        <label>Seleccionar cuenta:</label>
        <select name="numeroCuenta" required>
            <?php foreach ($cuentas as $c): ?>
                <option value="<?php echo htmlspecialchars($c->getNumeroCuenta()); ?>">
                    <?php echo htmlspecialchars($c->getNumeroCuenta()) . ' - ' . htmlspecialchars($c->getNombreTitular()) . ' ($' . number_format($c->getSaldo(), 0, ',', '.') . ')';
                ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>
        <label>Acción:</label>
        <select name="accion" required>
            <option value="ingresar">Ingresar dinero</option>
            <option value="retirar">Retirar dinero</option>
            <option value="pagar">Pagar factura</option>
            <option value="transferir">Transferir a otra cuenta</option>
        </select><br><br>
        <label>Monto:</label>
        <input type="number" name="monto" step="0.01" min="0" required><br><br>
        <label>Cuenta destino (solo transferencia):</label>
        <select name="cuentaDestino">
            <?php foreach ($cuentas as $c): ?>
                <option value="<?php echo htmlspecialchars($c->getNumeroCuenta()); ?>">
                    <?php echo htmlspecialchars($c->getNumeroCuenta());
                ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>
        <input type="submit" value="Ejecutar operación">
    </form>

    <p><a href="?reset=1" style="color:red;">Eliminar todas las cuentas (reiniciar sesión)</a></p>
</body>
</html>

<?php
if (isset($_GET['reset'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
