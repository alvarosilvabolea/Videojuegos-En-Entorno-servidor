<?php

$edad = 20;

if ($edad < 18) {
    echo "Con $edad año es menor de edad.";
} elseif ($edad == 18) {
    echo "Tiene exactamente 18 años, acaba de alcanzar la mayoría de edad.";
} else {
    echo "Con $edad años, es mayor de edad.";
}
?>