<?php
namespace App\Controllers;

// aqui llamamos el modelo de User.
use App\Models\User;

/*
 clase UserController:
 Controlador para la gestion de los usuario(empleado).
 */
class UserController {
    
    // $model almacena los datos del modelo User.
    private  $model;

     // este metodo sirve para estraer los datos del modelo User.
    public function __construct( $model) {
        $this->model = $model;
    }

    // este motodo es para poder registrar un nuevo usuario(empleado).
    public function register( $data) {
        return $this->model->create($data);
    }

    // este metodo sirve para obtiener un  usuario(empleado) por su ID.
    public function getUser( $id)  {
        return $this->model->read($id);
    }

    // este metodo sirve para actualizar los datos de un usuario(empleado).
    public function updateUser( $id,  $data) {
        return $this->model->update($id, $data);
    }

    // este metodo sirve para eliminar a un usuario(empleado).
    public function deleteUser( $id) {
        return $this->model->delete($id);
    }
    
    // este metodo es para poder optener una lista  de todos los usuario(empleado) registrados.
    public function listUsers()  {
        return $this->model->getAll();
    }
}