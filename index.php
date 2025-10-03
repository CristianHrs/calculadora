<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Estadística</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h2>📊 Calculadora Estadística</h2>
        <form method="post" action="procesar.php">
            <label for="numeros">Ingrese números separados por coma:</label><br>
            <input type="text" name="numeros" id="numeros" placeholder="Ej: 5,10,15,20" required><br>

            <label for="operacion">Seleccione operación:</label><br>
            <select name="operacion" id="operacion">
                <option value="media">Media Aritmética</option>
                <option value="desviacion">Desviación Estándar</option>
            </select><br>

            <button type="submit">Calcular</button>
        </form>
    </div>
</body>
</html>
