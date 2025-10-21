<?php

// esto hace que se cargue automaticamnete los archivos.
require_once '../../autoload.php';

// aqui llamamos a la clase DAtaBase para conectar con la base de datos.
use Config\DataBase;

// aqui llamamos el modelo del Book.
use App\Models\Book;

// aqui llamamos el modelo del Author.
use App\Models\Author;

// aqui llamamos el controlador del BookController.
use App\Controllers\BookController;

// aqui intaciamos la base de datos para su conexion.
$db = new DataBase();
$pdo = $db->connect();

// instanciamos el modelo de los Book.
$bookModel = new Book($pdo);

// instanciamos el modelo de los Author.
$authorModel = new Author($pdo);

// instanciamos el controlador de los BookController.
$controller = new BookController($bookModel);

// aqui podemos obtener la lista de los autores.
$authors = $authorModel->getAll();

// aqui podemos crear o actualizar un libro.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => $_POST['title'],
        'author_id' => $_POST['author_id'],
        'publisher' => $_POST['publisher'],
        'publication_year' => $_POST['publication_year'],
        'edition' => $_POST['edition'],
        'subjects' => $_POST['subjects'],
        'page_count' => $_POST['page_count'],
        'origin' => $_POST['origin'],
        'incorporation_date' => $_POST['incorporation_date'],
        'status' => $_POST['status']
    ];

    if (isset($_POST['id']) && $_POST['id'] !== '') {

        // aqui podemos actualizar un libro.
        $controller->updateBook($_POST['id'], $data);
    } else {

        // aqui podemos registrar un libro.
        $controller->createBook($data);
    }
}

// aqui podemos eliminar un libro.
if (isset($_GET['delete'])) {
    $controller->deleteBook($_GET['delete']);
}

// aqui podemos obtener un libro para editar.
$editBook = null;
if (isset($_GET['edit'])) {
    $editBook = $controller->getBook($_GET['edit']);
}

// aqui podemos obtener la lista de los libros.
$books = $controller->listBooks();
?>

<h2>Libros</h2>
<form method="POST">
    <input type="hidden" name="id" value="<?= $editBook['id'] ?? '' ?>">
    <input type="text" name="title" placeholder="Título" value="<?= $editBook['title'] ?? '' ?>" required><br>
    <select name="author_id" required>
        <option value="">Autor</option>
        <?php foreach ($authors as $a): ?>
        <option value="<?= $a['id'] ?>" <?= ($editBook && $editBook['author_id'] == $a['id']) ? 'selected' : '' ?>>
            <?= $a['full_name'] ?>
        </option>
        <?php endforeach; ?>
    </select><br>
    <input type="text" name="publisher" placeholder="Editorial" value="<?= $editBook['publisher'] ?? '' ?>" required><br>
    <input type="number" name="publication_year" placeholder="Año" value="<?= $editBook['publication_year'] ?? '' ?>" required><br>
    <input type="text" name="edition" placeholder="Edición" value="<?= $editBook['edition'] ?? '' ?>"><br>
    <textarea name="subjects" placeholder="Temas" required><?= $editBook['subjects'] ?? '' ?></textarea><br>
    <input type="number" name="page_count" placeholder="Páginas" value="<?= $editBook['page_count'] ?? '' ?>" required><br>
    <input type="text" name="origin" placeholder="Origen" value="<?= $editBook['origin'] ?? '' ?>"><br>
    <input type="date" name="incorporation_date" value="<?= $editBook['incorporation_date'] ?? '' ?>" required><br>
    <select name="status">
        <option value="available" <?= ($editBook && $editBook['status'] == 'available') ? 'selected' : '' ?>>Disponible</option>
        <option value="borrowed" <?= ($editBook && $editBook['status'] == 'borrowed') ? 'selected' : '' ?>>Prestado</option>
        <option value="maintenance" <?= ($editBook && $editBook['status'] == 'maintenance') ? 'selected' : '' ?>>Mantenimiento</option>
    </select><br>
    <button type="submit"><?= $editBook ? 'Actualizar' : 'Registrar' ?></button>
</form>

<table border="1">
    <tr><th>ID</th><th>Título</th><th>Editorial</th><th>Año</th><th>Acciones</th></tr>
    <?php foreach ($books as $b): ?>
    <tr>
        <td><?= $b['id'] ?></td>
        <td><?= $b['title'] ?></td>
        <td><?= $b['publisher'] ?></td>
        <td><?= $b['publication_year'] ?></td>
        <td>
            <a href="?edit=<?= $b['id'] ?>">Editar</a> |
            <a href="?delete=<?= $b['id'] ?>">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>