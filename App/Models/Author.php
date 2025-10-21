<?php
namespace App\Models;

// aqui llamamos el modelo de BaseModel.
use App\Models\BaseModel;

use PDO;


/*
 clase Author que herada los metodos del modelo BaseModel.
 modelo sirve para hacer las funciones CRUD del autor.

*/
class Author extends BaseModel {

   // este metodo sirve para agregar a un nuevo autor.
    public function create($data) {
        $sql = "INSERT INTO authors (full_name, birth_date, nationality) VALUES (:full_name, :birth_date, :nationality)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    // este metodo sirve para obtener los autores por ID.
    public function read($id) {
        $stmt = $this->db->prepare("SELECT * FROM authors WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // este metodo sirve para actualizar los datos de los autores.
        public function update($id, $data) {
        $sql = "UPDATE authors SET full_name = :full_name, birth_date = :birth_date, nationality = :nationality WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    // este metodo sirve para eliminar un autor por su ID.
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM authors WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // este metodo sirve para solicitar la lista de los autores.
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM authors");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}