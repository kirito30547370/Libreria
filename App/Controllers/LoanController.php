<?php
namespace App\Controllers;

// aqui llamamos el modelo de Loan.
use App\Models\Loan;

/*
 clase LoanController:
 Controlador para la gestion de prestamos de libros.
 */
class LoanController {

    // $model almacena los datos del modelo Loan.
    private  $model;

   // este metodo sirve para estraer los datos del modelo Loan.
    public function __construct($model) {
        $this->model = $model;
    }

   // este motodo es para poder registrar un nuevo prestamos.
    public function createLoan($data) {
        return $this->model->create($data);
    }

   // este metodo sirve para obtiener un prestamos por su ID.
    public function getLoan( $id) {
        return $this->model->read($id);
    }

   // este metodo sirve para actualizar los datos de un prestamos.
    public function updateLoan( $id,  $data) {
        return $this->model->update($id, $data);
    }

    // este metodo sirve para eliminar a un prestamos.
    public function deleteLoan( $id) {
        return $this->model->delete($id);
    }

    // este metodo es para poder optener una lista  de todos los prestamos registrados.
    public function listLoans() {
        return $this->model->getAll();
    }

    /*
     este metodo es para mostrar la lista de  todos los prestamos realizados por un usuario especifico.
     lista de prestamos del usuario.
    */
    public function listLoansByUser( $userId) {
        return $this->model->getByUser($userId);
    }
}