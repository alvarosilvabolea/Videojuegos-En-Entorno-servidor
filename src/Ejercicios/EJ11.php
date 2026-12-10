<?php
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");

    if ($nombre !== "") {
        $nombreSeguro = htmlspecialchars($nombre, ENT_QUOTES, "UTF-8");
        $mensaje = "Hola, $nombreSeguro. ¡Bienvenido!";
    } else {
        $mensaje = "Por favor, introduce tu nombre antes de enviar.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Bienvenida</title>
</head>
<body>

    <form method="post" action="">
        <label for="nombre">Introduce tu nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
        <button type="submit">Enviar</button>
    </form>

    <?php if ($mensaje !== ""): ?>
        <p><strong><?= $mensaje ?></strong></p>
    <?php endif; ?>

</body>
</html>
