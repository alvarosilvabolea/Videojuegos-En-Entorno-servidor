<?php
echo "<h3>Números pares del 1 al 100:</h3>";

for ($i = 1; $i <= 100; $i++) {
    if ($i % 2 == 0) {
        echo "$i ";
    }
}

echo "<h3>Números impares del 1 al 100:</h3>";

for ($i = 1; $i <= 100; $i++) {
    if ($i % 2 != 0) {
        echo "$i ";
    }
}

echo "<h3>Números multiplos de 3 del 1 al 100:</h3>";

for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 == 0) {
        echo "$i ";
    }
}
?>
