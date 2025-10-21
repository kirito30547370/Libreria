<?php
namespace App\Controllers;


// aqui llamamos el modelo del User.
use App\Models\User;


/*
  clase AuthController:
  controlador para la gestion del inicio de sesion.
*/
class AuthController {

    // $userModel almacenas los datos del modelo User.
    private $userModel;

    // este metodo sirve para estraer los datos del modelo User.
    public function __construct(User $userModel) {
        $this->userModel = $userModel;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // este metodo es para verificar los datos para el inicio de sesion.
    public function login($username, $password) {
        $users = $this->userModel->getAll();

        /*
        este foreach es para comprovar los datos de la base de datos y los que introduce el  usuario(empleado).
        si los datos coinsiden retorna true y si no coinsiden retorna false.
        */
        foreach ($users as $user) {
            if ($user['username'] === $username && $user['password'] === $password) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                // si el usuario(empleado) esta registrado va a retornar true.
                return true;
            }
        }
        
        // si el usuario(empleado) no esta registrado va a retornar false.
        return false;
    }

    // este metodo es para autentificar el usuario(empleado).
    public function isAuthenticated() {
        return isset($_SESSION['user_id']);
    }

    // este metodo es para cerrar el inicio de sesion.
    public function logout() {
        session_destroy();
    }
}