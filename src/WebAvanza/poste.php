<?php
if($_SERVER['REQUEST_METHOD']=='GET'){
    $url = "http://www.zaragoza.es/sede/servicio/urbanismo-infraestructuras/transporte-urbano/linea-autobus/{$_GET['linea']}.json"; 

    $respuesta = json_decode(file_get_contents($url));
    $postes = $respuesta->result;
    
?>

<form action="" method="post">
    <select name="poste">
        <?php
        foreach ($postes as $poste) {  
            if(property_exists($poste,'title')) {
                $id=basename($poste->about);
                echo "<option value=$id>".$poste->title."</option>";
            }
            }
        ?>
    </select>
    <input type="submit" value="Enviar"> 
</form>

<?php
}
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $url = "https://www.zaragoza.es/api/recurso/urbanismo-infraestructuras/transporte-urbano/poste/{$_POST['poste']}.json";
    $respuesta=json_decode(file_get_contents($url));

    foreach($respuesta->destinos as $linea){
        echo $linea->linea. " - ". $linea->destino."<br>";
        echo $linea->primero."<br>";
        if(property_exists($linea,"segundo")) {
            echo $linea->segundo."<br>";
        }
        echo"<br>";
    }
}
?>

