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

// variable para manejar errores.
$error = '';

// aqui verifica si los dstos vienen por el metodo POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';


    // despues del registro lo manda para la pagina inicial.
    if ($auth->login($username, $password)) {
        header('Location: ./dashboard.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos';
    }
}
?>

<h2>Iniciar sesión</h2>
<?php if ($error): ?>
    <p><?php echo $error; ?></p>
<?php endif; ?>
<form method="POST">
    <label>Usuario:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Ingresar</button>
</form>
<br>
<a href="App/views/register.php">¿No tienes cuenta? Regístrate</a>