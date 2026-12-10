<?php
$url = "https://zaragoza.es/sede/servicio/urbanismo-infraestructuras/transporte-urbano/linea-autobus.json";

$respuesta=json_decode(file_get_contents($url));

foreach($respuesta->result as $linea) {
    $numero=basename($linea);
    echo "<a href=poste.php?linea=$numero>Linea $numero</a><br>";
}
?>
