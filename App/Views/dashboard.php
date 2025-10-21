<?php

// esto hace que se cargue automaticamnete los archivos.
require_once __DIR__ . '/../../autoload.php';

// aqui llamamos a la clase DAtaBase para conectar con la base de datos.
use Config\DataBase;

// aqui llamamos el modelo del User.
use App\Models\User;

// aqui llamamos el controlador del AuthController.
use App\Controllers\AuthController;

// aqui intaciamos la base de datos para su conexion.
$db = new DataBase();
$pdo = $db->connect();

// instanciamos el modelo de los Borrower.
$userModel = new User($pdo);

// instanciamos el modelo de los Borrower.
$auth = new AuthController($userModel);

if (!$auth->isAuthenticated()) {
    header('Location: ./login.php');
    exit;
}
?>

<h2>Bienvenido, <?php echo $_SESSION['username']; ?></h2>
<ul>
<ul>
    <li><a href="./autor.php">Autores</a></li>
    <li><a href="./libro.php">Libros</a></li>
    <li><a href="./prestamo.php">Préstamos</a></li>
    <li><a href="./borrowers.php">Prestatarios</a></li> 
</ul>
</ul>
<a href="logout.php">Cerrar sesión</a>