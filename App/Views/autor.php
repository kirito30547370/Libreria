<?php

// esto hace que se cargue automaticamnete los archivos.
require_once __DIR__ . '/../../autoload.php';

// aqui llamamos a la clase DAtaBase para conectar con la base de datos.
use Config\DataBase;

// aqui llamamos el modelo del Author.
use App\Models\Author;

// aqui llamamos al comtrolador AuthorController.
use App\Controllers\AuthorController;

// aqui intaciamos la base de datos para su conexion.
$db = new DataBase();
$pdo = $db->connect();

// instanciamos el modelo de los autores
$authorModel = new Author($pdo);

// instanciamos el controlador de los autores
$controller = new AuthorController($authorModel);

//  esto los utilizamos para crear o actualizar los datos de los autores.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'full_name' => $_POST['full_name'],
        'birth_date' => $_POST['birth_date'],
        'nationality' => $_POST['nationality']
    ];

    if (isset($_POST['id']) && $_POST['id'] !== '') {

        // aqui podemos actualizar un autor.
        $controller->updateAuthor($_POST['id'], $data);
    } else {

        // aqui podemos registrar un author.
        $controller->createAuthor($data);
    }
}

// con esto podemos eliminar a un autor.
if (isset($_GET['delete'])) {
    $controller->deleteAuthor($_GET['delete']);
}

// aqui podemos obtener un autor para editar.
$editAuthor = null;
if (isset($_GET['edit'])) {
    $editAuthor = $controller->getAuthor($_GET['edit']);
}
// aqui podemos obtener la lista de autores.
$authors = $controller->listAuthors();
?>



<h2>Autores</h2>
<form method="POST">
    <input type="hidden" name="id" value="<?= $editAuthor['id'] ?? '' ?>">
    <input type="text" name="full_name" placeholder="Nombre completo" value="<?= $editAuthor['full_name'] ?? '' ?>" required><br>
    <input type="date" name="birth_date" value="<?= $editAuthor['birth_date'] ?? '' ?>" required><br>
    <input type="text" name="nationality" placeholder="Nacionalidad" value="<?= $editAuthor['nationality'] ?? '' ?>" required><br>
    <button type="submit"><?= $editAuthor ? 'Actualizar' : 'Registrar' ?></button>
</form>

<table border="1">
    <tr><th>ID</th><th>Nombre</th><th>Nacimiento</th><th>Nacionalidad</th><th>Acciones</th></tr>
    <?php foreach ($authors as $a): ?>
    <tr>
        <td><?= $a['id'] ?></td>
        <td><?= $a['full_name'] ?></td>
        <td><?= $a['birth_date'] ?></td>
        <td><?= $a['nationality'] ?></td>
        <td>
            <a href="?edit=<?= $a['id'] ?>">Editar</a> |
            <a href="?delete=<?= $a['id'] ?>">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>