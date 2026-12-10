<?php
$uri=$_SERVER["REQUEST_URI"];
// Esto separa en un array asociativo
$uri=explode("/",rtrim($uri,'/'));
$recurso=$uri[2] ?? null;
$id=$uri[3] ?? null;
$adicional=$uri[4] ?? null;
if(!in_array($recurso,["videojuego","usuario","valoracion","categoria"])){
    include "api/readme.php";
    exit();
}
else {
    if (!is_null($id)) {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            include "api/readme.php";
            exit();
        }
    }
    if(isset($uri[5])){
        include "api/readme.php";
        exit();
    }
    
    include "api/{$recurso}/controlador.php";
}
//Damos soporte a estas:
// - GET api/videojuego/5
// - PUT api/videojuego/5
// - DELETE api/videojuego/5
// - GET api/videojuego
// - GET api/categoria/2/videojuegos
// - GET api/usuario/3/valoraciones
// De momento no damos soportes a estas:
// - api/videojuego/find/5
// - api/videojuego/find/5