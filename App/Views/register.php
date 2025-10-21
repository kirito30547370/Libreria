<?php

// esto hace que se cargue automaticamnete los archivos.
require_once __DIR__ . '/../../autoload.php';

// aqui llamamos a la clase DAtaBase para conectar con la base de datos.
use Config\DataBase;

// aqui llamamos el modelo del User.
use App\Models\User;

// aqui llamamos el controlador del UserController.
use App\Controllers\UserController;

// aqui intaciamos la base de datos para su conexion.
$db = new DataBase();
$pdo = $db->connect();

// instanciamos el modelo de los User.
$userModel = new User($pdo);

// instanciamos el controlador de los UserController.
$userController = new UserController($userModel);

// variable para manejar errores.
$mensaje = '';

// aqui verifica si los dstos vienen por el metodo POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // este array tiene los datos necesarios para el registro.
    $data = [
        'username' => $_POST['username'] ?? '',
        'email' => $_POST['email'] ?? '',
        'password' => $_POST['password'] ?? ''
    ];

    // despues del registro lo manda para la pagina inicial.
    if ($userController->register($data)) {
        header('Location: ../../dashboard.php');
        exit;
    } else {

        $mensaje = 'Error al registrar usuario';
    }
}
?>

<h2>Registro de usuario</h2>
<?php if ($mensaje): ?>
    <p><?php echo $mensaje; ?></p>
<?php endif; ?>
<form method="POST">
    <label>Usuario:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Registrarse</button>
</form>
<br>
<a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>