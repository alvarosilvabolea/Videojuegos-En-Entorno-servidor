<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Temperaturas</title>
</head>
<body>

    <h2>Conversor de Temperaturas</h2>

    <form method="POST" action="">
        <label for="temperatura">Introduce la temperatura:</label>
        <input type="number" id="temperatura" name="temperatura" step="any" required>

        <label for="conversion">Tipo de conversión:</label>
        <select id="conversion" name="conversion">
            <option value="c_a_f">Celsius a Fahrenheit (°C → °F)</option>
            <option value="f_a_c">Fahrenheit a Celsius (°F → °C)</option>
        </select>

        <button type="submit">Convertir</button>
    </form>

    <br>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        
        if (isset($_POST["temperatura"]) && is_numeric($_POST["temperatura"])) {
            $temp = floatval($_POST["temperatura"]);
            $tipo = $_POST["conversion"] ?? "c_a_f";

            if ($tipo === "c_a_f") {
                $resultado = ($temp * 9 / 5) + 32;
                $resultadoFormateado = round($resultado, 2);
                echo "<p><strong>$temp °C</strong> equivalen a <strong>$resultadoFormateado °F</strong>.</p>";
            } elseif ($tipo === "f_a_c") {
                $resultado = ($temp - 32) * 5 / 9;
                $resultadoFormateado = round($resultado, 2);
                echo "<p><strong>$temp °F</strong> equivalen a <strong>$resultadoFormateado °C</strong>.</p>";
            } else {
                echo "<p style='color: red;'><strong>Error:</strong> Tipo de conversión no válido.</p>";
            }
        } else {
            echo "<p style='color: red;'><strong>Error:</strong> Por favor, introduce un número válido.</p>";
        }
    }
    ?>

</body>
</html>
