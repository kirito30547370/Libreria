<?php
namespace App\Controllers;

// aqui llamamos el modelo Borrower.
use App\Models\Borrower;

/*
 clase BorrowerController:
 Controlador para la gestion de los prestarios(clientes).
*/
class BorrowerController {

    // $model almacena los datos del modelo Borrower.
    private $model;

    // este metodo sirve para estraer los datos del modelo Borrower.
    public function __construct($model) {
        $this->model = $model;
    }

    // este motodo es para poder registrar un nuevo prestarios(clientes).
    public function createBorrower($data) {
        return $this->model->create($data);
    }

    // este metodo sirve para obtiener un prestarios(clientes) por su ID.
     public function getBorrower($id) {
        return $this->model->getById($id);
    }

    // este metodo sirve para actualizar los datos de un prestarios(clientes).
    public function updateBorrower($id, $data) {
        return $this->model->update($id, $data);
    }

    // este metodo sirve para eliminar a un prestarios(clientes).
    public function deleteBorrower($id) {
        return $this->model->delete($id);
    }

    // este metodo es para poder optener una lista  de todos los prestarios(clientes) registrados.
    public function listBorrowers() {
        return $this->model->getAll();
    }
}