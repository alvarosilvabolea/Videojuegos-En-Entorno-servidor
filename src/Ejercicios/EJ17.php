<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clasificacion de persona</title>
</head>
<body>

    <h2>Clasificacion de persona</h2>

    <form method="POST" action="">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="edad">Edad:</label>
        <input type="number" id="edad" name="edad" step="int" required>

        <label for="altura">Altura:</label>
        <input type="number" id="altura" name="altura" step="0.01" required>

        <button type="submit">Calcular</button>
    </form>

    <br>
    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        
        if (isset($_POST["nombre"]) && isset($_POST["edad"]) && isset($_POST["altura"])) {
            $nombre = htmlspecialchars($_POST["nombre"]);
            $edad = intval($_POST["edad"]);
            $altura = floatval($_POST["altura"]);

            // Clasificación por edad
            if ($edad >= 0 && $edad <= 12) {
                $clasificacion = "Niño/a";
            } elseif ($edad >= 13 && $edad <= 17) {
                $clasificacion = "Adolescente";
            } elseif ($edad >= 18 && $edad <= 64) {
                $clasificacion = "Adulto/a";
            } else {
                $clasificacion = "Persona mayor";
            }

            echo "Nombre: " . $nombre . "<br>";
            echo "Edad: " . $edad . " años (" . $clasificacion . ")<br>";
            echo "Altura: " . $altura . " metros";
        }
    }
    ?>



</body>
</html>