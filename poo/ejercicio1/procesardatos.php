<?php
// Incluir la clase Empleado (según solicita la guía, usando include)
include 'clases/Empleado.class.php';

$empleado = new Empleado();
$empleado->inicializar(
    $_POST['nombre'],
    $_POST['sueldo'],
    $_POST['email'],
    $_POST['fecha_nacimiento'],
    $_POST['peso'],
    $_POST['altura']
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado - Empleado</title>
</head>
<body>
    <h2>Datos del Empleado</h2>
    <?php $empleado->imprimir(); ?>
    <?php $empleado->calcularEdad(); ?>
    <br>
    <a href="index.php">Volver al formulario</a>
</body>
</html>
