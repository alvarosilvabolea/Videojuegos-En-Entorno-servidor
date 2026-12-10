<?php
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $num1 = trim($_POST["num1"] ?? "");
    $num2 = trim($_POST["num2"] ?? "");
    $operacion = trim($_POST["operacion"] ?? "");

    if ($num1 !== "" && $num2 !== "") {
        $suma = $num1 + $num2;
        $resta = $num1 - $num2;
        $multiplicacion = $num1 * $num2;
        $division = ($num2 != 0) ? ($num1 / $num2) : "Error (no se puede dividir por 0)";

        switch ($operacion) {
            case "suma":
                $mensaje = "Suma: $suma";
                break;
            case "resta":
                $mensaje = "Resta: $resta";
                break;
            case "multiplicacion":
                $mensaje = "Multiplicación: $multiplicacion";
                break;
            case "division":
                $mensaje = "División: $division";
                break;
            default:
                $mensaje = "Suma: $suma <br>
                            Resta: $resta <br>
                            Multiplicación: $multiplicacion <br>
                            División: $division";
                break;
        }
    } else {
        $mensaje = "Por favor, introduce dos números válidos antes de calcular.";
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
        <label for="num1">Número 1:</label>
        <input type="number" step="any" id="num1" name="num1" required>

        <label for="num2">Número 2:</label>
        <input type="number" step="any" id="num2" name="num2" required>

        <label for="operacion">Operación:</label>
        <select id="operacion" name="operacion">
            <option value="todas">Mostrar todas</option>
            <option value="suma">Suma</option>
            <option value="resta">Resta</option>
            <option value="multiplicacion">Multiplicación</option>
            <option value="division">División</option>
        </select>

        <button type="submit">Calcular</button>
    </form>


    <?php if ($mensaje !== ""): ?>
        <p><strong><?= $mensaje ?></strong></p>
    <?php endif; ?>

</body>
</html>



