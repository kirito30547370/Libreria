<?php
/*
aqui solicitamos que se cargue el archivo autoload una sola vez. 
con esto evitamos que el sistema se sobre cargue.
*/
require_once 'autoload.php';

/*
 aqui con el comando use a la clase DataBase  podemos solicitar todo la informacion que este en el archivo de la base de datos.
 esto maneja la conexion a la base de datos.
*/
use Config\DataBase;

/*
 aqui con el comando use use App\Models\User podemos solicitar todo la informacion que este en el archivo del modelo del usuario(es el empleado).
 esto maneja las acciones permitidas para el usuario(es el empleado).
*/
use App\Models\User;

/*
 aqui con el comando use use App\Controllers\AuthController podemos solicitar todo la informacion que este en el archivo del controlador del usuario(es el empleado).
 esto maneja las acciones para el inicio de sesion del usuario(es el empleado).
*/
use App\Controllers\AuthController;

/*
aqui lo que hacemos es instanciar la clase de DataBase para hacer la conexion a la base de datos.
guardamos la nueva instancia en la variable $db.
*/
$db= new DataBase();

// aqui indicamos que la nueva instancia que va a acceder al metodo conectar() para poder hacer la conexion a la base de datos.
$pdo= $db->connect();

// aqui lo que hacemos es instanciar el modelo de usuario(es el empleado).
$userModel= new User($pdo);

// aqui lo que hacemos es instanciar el controlador del usuario(es el empleado) para poder hacer funcionar el login.
$auth= new AuthController($userModel);

/*
aqui hacemos que se cargue automaticamente el login cuando se cargue el index.
usamos require_once para que el login se cargue una sola vez, mientras que el sistema este funcionando.
*/
require_once 'App/Views/login.php';