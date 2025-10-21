<?php
namespace App\Models;

// aqui llamamos el modelo de BaseModel.
use App\Models\BaseModel;

use PDO;

/* 
  clase Book que herada los metodos del modelo BaseModel.
  modelo sirve para hacer las funciones CRUD del los libros.
 */
class Book extends BaseModel {

    // este metodo sirve para registar nuevos libros.
    public function create($data) {
        $sql = "INSERT INTO books (title, author_id, publisher, publication_year, edition, subjects, page_count, origin, incorporation_date, status)
                VALUES (:title, :author_id, :publisher, :publication_year, :edition, :subjects, :page_count, :origin, :incorporation_date, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    // este metodo sirve para obtener los libros por ID.
    public function read($id) {
        $stmt = $this->db->prepare("SELECT * FROM books WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // este metodo sirve para actualizar los datos de los libros.
    public function update($id, $data) {
        $sql = "UPDATE books SET title = :title, author_id = :author_id, publisher = :publisher, publication_year = :publication_year,
                edition = :edition, subjects = :subjects, page_count = :page_count, origin = :origin, incorporation_date = :incorporation_date,
                status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    // este metodo sirve para eliminar un libro por ID.
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM books WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // este metodo sirve para solicitar la lista de los libros.
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM books");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}