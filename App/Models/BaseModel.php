<?php
namespace App\Models;

/*
 clase BaseModel:
  modelo base para modelos que proporciona acceso a PDO.
*/
 class BaseModel {

    // donde se va a guardar la conexion de la base de datos.
    protected $db;

    // metodo que accede a la conexion a la base de datos.
    public function __construct( $db) {
        $this->db = $db;
    }
}