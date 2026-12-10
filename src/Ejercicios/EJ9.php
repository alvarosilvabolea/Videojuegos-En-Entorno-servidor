<?php

$notas = [7.5, 4.0, 9.2, 6.8, 3.5, 8.0, 5.0, 4.9, 10.0, 6.2];

$numAlumnos = 0;
$sumaNotas = 0;
$notaMaxima = 0;
$notaMinima = 10;
$aprobados = 0;
$suspensos = 0;

foreach ($notas as $nota) {
    if ($nota < 0 || $nota > 10) {
        echo "Nota no válida ignorada: " . $nota . "\n";
        continue;
    }

    $numAlumnos++;
    $sumaNotas += $nota;

    if ($nota > $notaMaxima) {
        $notaMaxima = $nota;
    }

    if ($nota < $notaMinima) {
        $notaMinima = $nota;
    }

    if ($nota >= 5) {
        $aprobados++;
    } else {
        $suspensos++;
    }
}

if ($numAlumnos > 0) {
    $notaMedia = $sumaNotas / $numAlumnos;

    echo "Número de alumnos válidos: " . $numAlumnos . "\n";
    echo "Nota media: " . round($notaMedia, 2) . "\n";
    echo "Nota más alta: " . $notaMaxima . "\n";
    echo "Nota más baja: " . $notaMinima . "\n";
    echo "Número de aprobados: " . $aprobados . "\n";
    echo "Número de suspensos: " . $suspensos . "\n";
} else {
    echo "No hay notas válidas entre 0 y 10 para calcular.\n";
}

?>
