<?php

// esto hace que se cargue automaticamnete los archivos.
require_once '../../autoload.php';

// aqui llamamos a la clase DAtaBase para conectar con la base de datos.
use Config\DataBase;

// aqui llamamos el modelo del Borrower.
use App\Models\Borrower;

// aqui llamamos el controlador del BorrowerController.
use App\Controllers\BorrowerController;

// aqui instaciamos la base de datos para su conexion.
$db = new DataBase();
$pdo = $db->connect();

// instanciamos el modelo de los Borrower.
$borrowerModel = new Borrower($pdo);

// instanciamos el controlador de los BorrowerController.
$controller = new BorrowerController($borrowerModel);

// aqui podemos crear o actualizara un prestarios(clientes).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'first_name' => $_POST['first_name'],
        'last_name' => $_POST['last_name'],
        'address' => $_POST['address'],
        'phone' => $_POST['phone'],
        'email' => $_POST['email']
    ];

    if (!empty($_POST['id'])) {

        // aqui podemos actualizar un prestario(cliente).
        $controller->updateBorrower($_POST['id'], $data);
    } else {

        // aqui podemos registar un prestario(cliente).
        $controller->createBorrower($data);
    }
}

// aqui pódemos eliminar un prestarios(clientes).
if (isset($_GET['delete'])) {
    $controller->deleteBorrower($_GET['delete']);
}

// aqui podemos obtener un prestatario para editar.
$editBorrower = null;
if (isset($_GET['edit'])) {
    $editBorrower = $controller->getBorrower($_GET['edit']);
}

// aqui podemos obtener la lista de los prestarios(clientes).
$borrowers = $controller->listBorrowers();
?>

<h2>Gestión de Prestatarios</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $editBorrower['id'] ?? '' ?>">

    <label>Nombre:</label><br>
    <input type="text" name="first_name" value="<?= $editBorrower['first_name'] ?? '' ?>" required><br><br>

    <label>Apellido:</label><br>
    <input type="text" name="last_name" value="<?= $editBorrower['last_name'] ?? '' ?>" required><br><br>

    <label>Dirección:</label><br>
    <input type="text" name="address" value="<?= $editBorrower['address'] ?? '' ?>"><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="phone" value="<?= $editBorrower['phone'] ?? '' ?>"><br><br>

    <label>Correo electrónico:</label><br>
    <input type="email" name="email" value="<?= $editBorrower['email'] ?? '' ?>"><br><br>

    <button type="submit"><?= $editBorrower ? 'Actualizar' : 'Registrar' ?></button>
</form>

<hr>

<h3>Listado de prestatarios</h3>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre completo</th>
        <th>Dirección</th>
        <th>Teléfono</th>
        <th>Email</th>
        <th>Acciones</th>
    </tr>
    <?php foreach ($borrowers as $b): ?>
    <tr>
        <td><?= $b['id'] ?></td>
        <td><?= $b['first_name'] . ' ' . $b['last_name'] ?></td>
        <td><?= $b['address'] ?></td>
        <td><?= $b['phone'] ?></td>
        <td><?= $b['email'] ?></td>
        <td>
            <a href="?edit=<?= $b['id'] ?>">Editar</a> |
            <a href="?delete=<?= $b['id'] ?>">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>