<?php
function calcular_media($datos) {
    return array_sum($datos) / count($datos);
}

function calcular_desviacion($datos) {
    $media = calcular_media($datos);
    $suma = 0;
    foreach ($datos as $valor) {
        $suma += pow($valor - $media, 2);
    }
    return sqrt($suma / count($datos));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entrada = $_POST["numeros"];
    $operacion = $_POST["operacion"];

    // Convertir a arreglo de números
    $datos = array_map('floatval', explode(",", $entrada));

    echo "<!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <title>Resultado</title>
        <link rel='stylesheet' href='estilos.css'>
    </head>
    <body>
        <div class='container'>";

    if ($operacion == "media") {
        $resultado = calcular_media($datos);
        echo "<div class='resultado'>📌 La Media Aritmética es: <strong>$resultado</strong></div>";
    } elseif ($operacion == "desviacion") {
        $resultado = calcular_desviacion($datos);
        echo "<div class='resultado'>📌 La Desviación Estándar es: <strong>$resultado</strong></div>";
    }

    echo "<a href='index.php'>🔙 Volver</a>
        </div>
    </body>
    </html>";
}
?>
