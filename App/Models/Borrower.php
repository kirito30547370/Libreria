<?php
namespace App\Models;

// aqui llamamos el modelo de BaseModel.
use App\Models\BaseModel;

use PDO;

/*
 clase Borrowerque que herada los metodos del modelo BaseModel.
 modelo sirve para hacer las funciones CRUD del prestarios(clientes).
*/
class Borrower extends BaseModel {
   
    // este metodo sirve para solicitar la lista de los prestario(cliente).
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM borrowers ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
  
    // este metodo sirve para obtener los prestario(cliente) por ID.
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM borrowers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // este metodo sirve para registar un nuevo prestario(cliente).
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO borrowers (first_name, last_name, address, phone, email) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['address'],
            $data['phone'],
            $data['email']
        ]);
    }

    // este metodo es para actualizar los datos del prestario(cliente).
    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE borrowers SET first_name = ?, last_name = ?, address = ?, phone = ?, email = ? WHERE id = ?");
        return $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['address'],
            $data['phone'],
            $data['email'],
            $id
        ]);
    }

    // este metodo sirve para eliminar un prestario(cliente) por ID.
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM borrowers WHERE id = ?");
        return $stmt->execute([$id]);
    }
}