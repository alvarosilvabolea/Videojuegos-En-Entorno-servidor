<?php
include "api/videojuego/modelo.php";
$metodo = $_SERVER["REQUEST_METHOD"];
if(!isset($id)){
    // estoy en el caso /api/videojuego
    switch($metodo){
        case 'GET':
            $respuesta=videojuegosTodos();
            break;
        case 'POST':
            if($id=insertaVideojuego($_POST)){
                $respuesta=['estado'=>'OK','id'=>$id];
            }
            else{
                $respuesta=['estado'=>'ERROR','mensaje'=>'No se pudo guardar el registro.'];
            }
            break;
    }
    $respuesta = videojuegosTodos();
}
else if(!isset($adicional)){
    // estoy en el caso /api/videojuego/x
    switch($metodo){
        case "GET":
            $respuesta = videojuego($id);

            break;
        case "PUT"|"PATCH":
            $data=null; // veremos como recuperar estos datos
            if($metodo=="PUT"){
                $data = rellenaVacios($data);
            }
            if(actualizaVideojuego($id,$data)){
                $respuesta=['estado'=>'OK'];
            }
            else{
                $respuesta=['estado'=>'ERROR',"mensaje"=>"No se pudo actualizar el registro"];
            }
            break;
        case "DELETE":
            if(eliminaVideojuego($id)){
                $respuesta=['estado'=>'OK'];
            }
            else{
                $respuesta=['estado'=>'ERROR',"mensaje"=>"No se pudo borrar el registro"];
            }
            break;
    }
}
else{
    // estoy en el caso /api/videojuego/X/valoracion ó /api/videojuego/X/categoria
    if($metodo == "GET" && $adicional=="valoracion"){
        $respuesta=valoracionesVideojuego($id);
    }
    elseif($metodo == "GET" && $adicional=="categoria"){
        $respuesta=categoriasVideojuego($id);
    }
    else{
        include "../readme.php";
        exit();
    }
}
header('Content-type: application/json');
echo json_encode($respuesta);