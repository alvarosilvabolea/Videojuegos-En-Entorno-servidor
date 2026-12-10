<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calcular una nota</title>
</head>
<body>

    <h2>Calculadora de Notas</h2>

    <form method="POST" action="">
        <label for="nota">Introduce una nota (0 - 10):</label>
        <input type="number" id="nota" name="nota" min="0" max="10" step="0.01" required>
        <button type="submit">Calcular</button>
    </form>

    <br>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        
        if (isset($_POST["nota"]) && is_numeric($_POST["nota"])) {
            $nota = floatval($_POST["nota"]);

            if ($nota < 0 || $nota > 10) {
                echo "<p style='color: red;'><strong>Error:</strong> La nota debe estar entre 0 y 10.</p>";
            } else {
                if ($nota < 5) {
                    $resultado = "Suspenso";
                } elseif ($nota < 7) {
                    $resultado = "Aprobado";
                } elseif ($nota < 9) {
                    $resultado = "Notable";
                } else {
                    $resultado = "Sobresaliente";
                }

                echo "<p>Con un <strong>$nota</strong>, tu calificación es: <strong>$resultado</strong>.</p>";
            }
        } else {
            echo "<p style='color: red;'><strong>Error:</strong> Por favor, introduce un valor numérico válido.</p>";
        }
    }
    ?>

</body>
</html>
