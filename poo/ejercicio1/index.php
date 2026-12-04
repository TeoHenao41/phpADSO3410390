<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1 - Empleado (POO)</title>
</head>
<body>
    <h2>Formulario de Empleado</h2>
    <form action="procesardatos.php" method="post">
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br><br>

        <label>Sueldo:</label>
        <input type="number" name="sueldo" step="0.01" min="0" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Fecha de nacimiento:</label>
        <input type="date" name="fecha_nacimiento" required><br><br>

        <label>Peso (kg):</label>
        <input type="number" name="peso" step="0.1" min="0" required><br><br>

        <label>Altura (m):</label>
        <input type="number" name="altura" step="0.01" min="0" required><br><br>

        <input type="submit" value="Procesar datos">
    </form>
    <br>
    <a href="javascript:history.back()">Volver</a>
</body>
</html>
