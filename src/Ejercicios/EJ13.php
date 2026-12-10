<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobar mayoría de edad</title>
</head>
<body>

    <h2>Comprobar mayoría de edad</h2>

    <form method="POST" action="">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
        <br><br>

        <label for="edad">Edad:</label>
        <input type="number" id="edad" name="edad" min="0" required>
        <br><br>

        <button type="submit">Comprobar</button>
    </form>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Limpiamos los datos recibidos
        $nombre = htmlspecialchars(trim($_POST["nombre"]));
        $edad = (int) $_POST["edad"];

        // Comprobamos las condiciones de edad
        if ($edad === 18) {
            echo "<p><strong>¡Felicidades! $nombre tiene exactamente 18 años y acaba de alcanzar la mayoría de edad.</strong></p>";
        } elseif ($edad > 18) {
            echo "<p>$nombre tiene $edad años y es mayor de edad.</p>";
        } else {
            echo "<p>$nombre tiene $edad años y es menor de edad.</p>";
        }
    }
    ?>

</body>
</html>
