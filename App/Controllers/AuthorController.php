<?php
namespace App\Controllers;

// aqui llamamos el modelo de Author.
use App\Models\Author;


/*
 clase AuthorController:
 controlador para la gestion de los autores .
*/
class AuthorController {

    // $model almacena los datos del del modelo Author.
    private  $model;

    // este metodo sirve para estraer los datos del modelo Author.
    public function __construct( $model) {
        $this->model = $model;
    }

    // este metodo poder registrar un nuevo autor.
    public function createAuthor( $data) {
        return $this->model->create($data);
    }
 
    // este metodo es para poder obtener los autores por ID.
    public function getAuthor( $id) {
        return $this->model->read($id);
    }

    // este metodo es para poder actualizar los datos de los autores.
    public function updateAuthor( $id,  $data) {
        return $this->model->update($id, $data);
    }
    
    // este metodo es para poderr eliminar a un autor.
    public function deleteAuthor( $id) {
        return $this->model->delete($id);
    }

    // este metodo es para poder obtener una lista de todos los  autores registrados.
    public function listAuthors()  {
        return $this->model->getAll();
    }
}