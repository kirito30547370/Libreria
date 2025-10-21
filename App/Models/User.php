<?php
namespace App\Models;

// aqui llamamos el modelo de BaseModel.
use App\Models\BaseModel;

use PDO;

/*
  class User que herada los metodos del modelo BaseModel
  modelo sirve para hacer las funciones CRUD de los usuarios(empleado).
*/
class User extends BaseModel {

    // este metodo sirve para registar un nuevo usuarios(empleado).
    public function create($data) {
        $sql = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function read($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // este metodo es para actualizar los datos del usuarios(empleado).
    public function update($id, $data) {
        $sql = "UPDATE users SET username = :username, email = :email, password = :password WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    // este metodo sirve para eliminar un usuarios(empleado) por ID.
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    
    // este metodo sirve para solicitar la lista de los usuarios(empleado).
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}