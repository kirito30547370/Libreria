<?php

// esto hace que se cargue automaticamnete los archivos.
require_once '../../autoload.php';

// aqui llamamos a la clase DAtaBase para conectar con la base de datos.
use Config\DataBase;

// aqui llamamos el modelo del Loan.
use App\Models\Loan;

// aqui llamamos el modelo del Borrower.
use App\Models\Borrower;

// aqui llamamos el modelo del Book.
use App\Models\Book;

// aqui llamamos el controlador del LoanController.
use App\Controllers\LoanController;

// aqui intaciamos la base de datos para su conexion.
$db = new DataBase();
$pdo = $db->connect();

// instanciamos el modelo de los Loan.
$loanModel = new Loan($pdo);

// instanciamos el modelo de los Borrower.
$borrowerModel = new Borrower($pdo);

// instanciamos el modelo de los Book.
$bookModel = new Book($pdo);

// instanciamos el modelo de los LoanController.
$controller = new LoanController($loanModel);

// aqui podemos podemos obtener la lista de los pretarios.
$borrowers = $borrowerModel->getAll();

// aqui podemos  obtener la lista de los libros.
$books = $bookModel->getAll();

// aqui podemos crear o actualizar un prestamo.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'book_id' => $_POST['book_id'],
        'borrower_id' => $_POST['borrower_id'],
        'loan_date' => $_POST['loan_date'],
        'expected_return_date' => $_POST['expected_return_date'],
        'actual_return_date' => $_POST['actual_return_date'] ?? null,
        'notes' => $_POST['notes'],
        'status' => $_POST['status']
    ];

    if (!empty($_POST['id'])) {

        // aqui podemos actualizar un prestamo.
        $controller->updateLoan($_POST['id'], $data);
    } else {

        // aqui podemos registrar un libro.
        $controller->createLoan($data);
    }
}

// aqui podemops eliminar  un prestamo.
if (isset($_GET['delete'])) {
    $controller->deleteLoan($_GET['delete']);
}

// aqui podemos obtener un prestamo para editar.
$editLoan = null;
if (isset($_GET['edit'])) {
    $editLoan = $controller->getLoan($_GET['edit']);
}

// aqui mostramos la lista de los prestamos.
$loans = $controller->listLoans();
?>

<h2>Gestión de Préstamos</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $editLoan['id'] ?? '' ?>">

    <label>Libro:</label><br>
    <select name="book_id" required>
        <option value="">Seleccione un libro</option>
        <?php foreach ($books as $b): ?>
        <option value="<?= $b['id'] ?>" <?= ($editLoan && $editLoan['book_id'] == $b['id']) ? 'selected' : '' ?>>
            <?= $b['title'] ?>
        </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Prestatario:</label><br>
    <select name="borrower_id" required>
        <option value="">Seleccione una persona</option>
        <?php foreach ($borrowers as $p): ?>
        <option value="<?= $p['id'] ?>" <?= ($editLoan && $editLoan['borrower_id'] == $p['id']) ? 'selected' : '' ?>>
            <?= $p['first_name'] . ' ' . $p['last_name'] ?>
        </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Fecha de préstamo:</label><br>
    <input type="date" name="loan_date" value="<?= $editLoan['loan_date'] ?? '' ?>" required><br><br>

    <label>Fecha esperada de devolución:</label><br>
    <input type="date" name="expected_return_date" value="<?= $editLoan['expected_return_date'] ?? '' ?>" required><br><br>

    <label>Fecha real de devolución:</label><br>
    <input type="date" name="actual_return_date" value="<?= $editLoan['actual_return_date'] ?? '' ?>"><br><br>

    <label>Notas:</label><br>
    <textarea name="notes"><?= $editLoan['notes'] ?? '' ?></textarea><br><br>

    <label>Estado:</label><br>
    <select name="status">
        <option value="active" <?= ($editLoan && $editLoan['status'] == 'active') ? 'selected' : '' ?>>Activo</option>
        <option value="returned" <?= ($editLoan && $editLoan['status'] == 'returned') ? 'selected' : '' ?>>Devuelto</option>
        <option value="overdue" <?= ($editLoan && $editLoan['status'] == 'overdue') ? 'selected' : '' ?>>Vencido</option>
    </select><br><br>

    <button type="submit"><?= $editLoan ? 'Actualizar préstamo' : 'Registrar préstamo' ?></button>
</form>

<hr>

<h3>Listado de préstamos</h3>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Libro</th>
        <th>Prestatario</th>
        <th>Fecha préstamo</th>
        <th>Esperada devolución</th>
        <th>Real devolución</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>
    <?php foreach ($loans as $l): ?>
    <tr>
        <td><?= $l['id'] ?></td>
        <td><?= $l['book_id'] ?></td>
        <td><?= $l['borrower_id'] ?></td>
        <td><?= $l['loan_date'] ?></td>
        <td><?= $l['expected_return_date'] ?></td>
        <td><?= $l['actual_return_date'] ?? '-' ?></td>
        <td><?= $l['status'] ?></td>
        <td>
            <a href="?edit=<?= $l['id'] ?>">Editar</a> |
            <a href="?delete=<?= $l['id'] ?>">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>