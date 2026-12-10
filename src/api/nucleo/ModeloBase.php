<?php

class ModeloBase{
    protected ?PDO $db;

    public function __construct(){
        $this->db =BaseDatos::obtenConexion();
    }
}
