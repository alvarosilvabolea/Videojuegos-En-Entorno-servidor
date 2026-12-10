<?php

function calcularPrecioConIVA($precio) {
    $iva = $precio * 0.21;
    $precioFinal = $precio + $iva;
    return $precioFinal;
}


function aplicarDescuento($precio, $descuento) {
    $rebaja = $precio * ($descuento / 100);
    $precioRebajado = $precio - $rebaja;
    return $precioRebajado;
}


$libro = calcularPrecioConIVA(20);
$mochila = calcularPrecioConIVA(50);
$reloj = calcularPrecioConIVA(100);

echo "Libro (20 €) con IVA: $libro €<br>";
echo "Mochila (50 €) con IVA: $mochila €<br>";
echo "Reloj (100 €) con IVA: $reloj €<br><br>";


$zapatillas = aplicarDescuento(80, 15); 
echo "Zapatillas (80 €) con 15% de descuento: $zapatillas €";
?>
