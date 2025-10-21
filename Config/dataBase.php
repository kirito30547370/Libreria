<?php
namespace Config;
/*
usamos PDO(PHP Data Objectets) para hacer mejor la conexion a la base de datos.
si la conexion falla esto nos retorna null en lugar de deterner el sistema
*/

// esta ser una propiedad de php para manejar mejor la conexion a la base de datos.
use PDO;

// se usa para capturar los errores que se generen en la conexion a a base de datos y mostarlos por pantalla.
use PDOException;

/*
  clase DataBase:
  se encarga de establecer la conexion con la base de datos  usando PDO.
*/
class DataBase {
    
    // nombre del host del servidor de base de datos.
     private  $dbHost = "localhost";

    // nombre de la base de datos.  
    private  $dbName = "library";

    // nombre de usuario para la conexion.
    private  $dbUser = "root";

    // contraseña del usuario.
    private  $dbPass = "";

    // instancia de conexion PDO.
    private  $conn = null;

    /*
    este metodo es para establecer la conexion a la base de datos.
    retorna la instancia PDO si la conexion fue exitosa, o null si fallo.
    */
    public function connect(): ?PDO {
        try {
            // se crea la instancia PDO con los parametros definidos.
            $this->conn = new PDO(
                "mysql:host=" . $this->dbHost . ";dbname=" . $this->dbName,
                $this->dbUser,
                $this->dbPass
            );

            // se configura el charset a UTF-8.
            $this->conn->exec("SET NAMES utf8");

            // se establece el modo de error para lanzar excepciones.
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $exception) {
            // se muestra el mensaje de error si la conexion falla.
            echo "Error de conexion: " . $exception->getMessage();
        }

        // se retorna la instancia PDO (va hacer null si falla).
        return $this->conn;
    }
}