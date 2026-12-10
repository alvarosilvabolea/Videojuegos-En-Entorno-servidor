<?php

$inventario = [
    ["nombre" => "Teclado mecánico", "precio" => 59.99, "stock" => 12],
    ["nombre" => "Ratón inalámbrico", "precio" => 24.50, "stock" => 3],
    ["nombre" => "Monitor 24 pulgadas", "precio" => 149.00, "stock" => 0],
    ["nombre" => "Auriculares gaming", "precio" => 45.00, "stock" => 4],
    ["nombre" => "Alfombrilla XL", "precio" => 15.95, "stock" => 20]
];

$valorTotalInventario = 0;
$productoMasCaro = $inventario; 

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario de la Tienda</title>
    <style>
        table { border-collapse: collapse; width: 60%; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>

    <h2>Inventario de Productos</h2>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Precio (€)</th>
                <th>Stock</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($inventario as $producto): ?>
                <?php
                    // 1. Sumar al valor total (precio por unidades disponibles)
                    $valorTotalInventario += $producto["precio"] * $producto["stock"];

                    // 2. Comprobar si es el producto con el precio más alto
                    if ($producto["precio"] > $productoMasCaro["precio"]) {
                        $productoMasCaro = $producto;
                    }

                    // 3. Determinar el mensaje de estado según el stock
                    if ($producto["stock"] == 0) {
                        $estado = "Agotado";
                    } elseif ($producto["stock"] < 5) {
                        $estado = "Pocas unidades";
                    } else {
                        $estado = "Disponible";
                    }
                ?>
                <tr>
                    <td><?= $producto["nombre"] ?></td>
                    <td><?= number_format($producto["precio"], 2, ',', '.') ?> €</td>
                    <td><?= $producto["stock"] ?></td>
                    <td><?= $estado ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><strong>Valor total del inventario:</strong> <?= number_format($valorTotalInventario, 2, ',', '.') ?> €</p>
    <p><strong>Producto con el precio más alto:</strong> <?= $productoMasCaro["nombre"] ?> (<?= number_format($productoMasCaro["precio"], 2, ',', '.') ?> €)</p>

</body>
</html>
