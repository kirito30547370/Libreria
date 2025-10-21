<?php

// registro de funcion de autocarga usando spl_autoload_register.
spl_autoload_register(function ($class) {

    /*
     reemplaza las barras invertidas de namespaces por el separador de directorios del sistema.
     Ejemplo: App\Controllers\Libro → App/Controllers/Libro (en Linux).
    */
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);

    /*
     construye la ruta completa del archivo de clase.
     se espera que la constante __DIR__ esté definida previamente como ruta base del proyecto.
    */
    $file = __DIR__ . DIRECTORY_SEPARATOR . $class . '.php';

    // verifica si el archivo existe y lo incluye.
    if (file_exists($file)) {

        // carga el archivo de clase solo una vez.
        require_once $file; 
    } else {

        // muestra un mensaje de error si el archivo no se encuentra.
        echo " Clase no encontrada: $file <br>";
    }
});