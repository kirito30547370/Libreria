<?php
namespace App\Controllers;

// aqui llamamos el modelo Book. 
use App\Models\Book;

/*
 clase BookController:
 Controlador para la gestion de libros.
*/
class BookController {

    // $model almacena los datos del modelo Book.
    private $model;

    // este metodo sirve para estraer los datos del modelo  Book.
    public function __construct($model) {
        $this->model = $model;
    }

    // este motodo es para poder registrar un nuevo libro.
    public function createBook($data) {
        return $this->model->create($data);
    }

    // este metodo sirve para obtiener un libro por su ID.
    public function getBook($id) {
        return $this->model->read($id);
    }

    // este metodo sirve para actualizar los datos de un libro.
    public function updateBook( $id,  $data) {
        return $this->model->update($id, $data);
    }

   // este metodo sirve para eliminar a un libro.
    public function deleteBook( $id) {
        return $this->model->delete($id);
    }

    // este metodo es para poder optener una lista  de todos los libros registrados.
    public function listBooks() {
        return $this->model->getAll();
    }
}