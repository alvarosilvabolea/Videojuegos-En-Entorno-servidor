<?php
$alumnos = ["Ana", "Luis", "Marta", "Carlos", "Lucía"];

foreach ($alumnos as $alumno) {
    echo $alumno . "<br>";
}

echo "<br>"; 
?>

<?php
$alumnos = ["Ana", "Luis", "Marta", "Carlos", "Lucía"];


foreach ($alumnos as $indice => $alumno) {
    $posicion = $indice + 1;
    echo $posicion . ". " . $alumno . "<br>";  
}
?>
