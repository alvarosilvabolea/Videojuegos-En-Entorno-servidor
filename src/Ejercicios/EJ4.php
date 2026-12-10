<?php

$nota = 7;

if ($nota < 0 || $nota > 10) {
    echo "Nota no valida";
} elseif ($nota < 5) {
    echo "Suspenso";
} elseif ($nota >= 5 && $nota < 7) {
    echo "Aprobado";
} elseif ($nota >= 7 && $nota < 9) {
    echo "Notable";
} elseif ($nota >= 9 && $nota <= 10) {
    echo "Sobresaliente";
}

?>
