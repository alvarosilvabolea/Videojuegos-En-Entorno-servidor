<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Precio final</title>
</head>
<body>

    <h2>Calculadora precio final</h2>

    <form method="POST" action="">
        <label for="precio">Introduce el precio del producto:</label>
        <input type="number" id="precio" name="precio" step="0.01" required>

        <label for="porcentaje">Introduce el porcentaje:</label>
        <input type="number" id="porcentaje" name="porcentaje" step="0.01" required>

        <button type="submit">Calcular</button>
    </form>

    <br>
        <?php
    function calcularDescuento($precio, $porcentaje) {
        return $precio * ($porcentaje / 100);
    }

    function calcularIva($cantidad) {
        return $cantidad * 0.21;
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        
        if (isset($_POST["precio"]) && is_numeric($_POST["precio"])) {
            $precio = floatval($_POST["precio"]);
        }
        if (isset($_POST["porcentaje"]) && is_numeric($_POST["porcentaje"])) {
            $porcentaje = floatval($_POST["porcentaje"]);
        }

        if (isset($precio) && isset($porcentaje)) {
            $descuento = calcularDescuento($precio, $porcentaje);
            $precioConDescuento = $precio - $descuento;
            $iva = calcularIva($precioConDescuento);
            $precioFinal = $precioConDescuento + $iva;

            echo "1. Importe del descuento: " . round($descuento, 2) . " €<br>";
            echo "2. Precio después del descuento: " . round($precioConDescuento, 2) . " €<br>";
            echo "3. IVA del 21 %: " . round($iva, 2) . " €<br>";
            echo "4. Precio final: " . round($precioFinal, 2) . " €";
        }
    }
    ?>


</body>
</html>