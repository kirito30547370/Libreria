<?php
namespace App\Models;

// aqui llamamos el modelo de BaseModel.
use App\Models\BaseModel;

use PDO;

/*
  clase Loan que herada los metodos del modelo BaseModel.
 modelo sirve para hacer las funciones CRUD de los prestamos de libros.
*/
class Loan extends BaseModel {

    // este metodo sirve para registar un nuevo prestamos.
    public function create($data) {
        $sql = "INSERT INTO loans (book_id, borrower_id, loan_date, expected_return_date, actual_return_date, status, notes)
                VALUES (:book_id, :borrower_id, :loan_date, :expected_return_date, :actual_return_date, :status, :notes)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    // este metodo sirve para obtener los prestamos por ID.
    public function read($id) {
        $stmt = $this->db->prepare("SELECT * FROM loans WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // este metodo es para actualizar los datos del prestamo.
    public function update($id, $data) {
        $sql = "UPDATE loans SET book_id = :book_id, borrower_id = :borrower_id, loan_date = :loan_date, expected_return_date = :expected_return_date,
                actual_return_date = :actual_return_date, status = :status, notes = :notes WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    // este metodo sirve para eliminar un prestamo por ID.
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM loans WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // este metodo sirve para solicitar la lista de los prestamos.
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM loans");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // este metodo sirve para obtener la lista de los prestarios(cliente).
    public function getByBorrower($borrowerId) {
        $stmt = $this->db->prepare("SELECT * FROM loans WHERE borrower_id = :borrower_id");
        $stmt->execute(['borrower_id' => $borrowerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}