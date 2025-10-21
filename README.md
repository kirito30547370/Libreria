#  Librery – sistema de gestion para librerias

> proyecto academico desarrollado por Gabriel Cobo para facilitar el control de libros, autores, clientes y prestamos en una libreria pequeña.

---

## descripcion general

Librery es un sistema web desarrollado en PHP con arquitectura MVC, diseñado para que una libreria pueda gestionar sus registros de forma digital. Permite registrar libros, autores, clientes(prestarios), empleados(usuarios del sistema) y controlar los prestamos realizados. Su objetivo es reemplazar el uso de cuadernos fisicos, evitando perdida de informacion y mejorando la eficiencia.

---

##  tecnologias utilizadas

- PHP 7.2  
- Apache 2.4  
- phpMyAdmin 4.8.4  
- MySQL  
- Arquitectura MVC

---

## modelos implementados

el sistema incluye los siguientes modelos:

- **usuario (User)**  
  representa a los empleados que acceden al sistema. Incluye registro, login y cierre de sesion.

- **prestatario (Borrower)**  
  clientes que solicitan prestamos de libros. Se registran y se relacionan con los prestamos.

- **autor (Author)**  
  contiene informacióo de los autores de los libro.
  
  **libros (Book)**  
  incluye titulo, autor, categoria y disponibilidad.
  
  **prestamo (Loan)**  
  registra los prestamos realizados por los clientes.
  
  **registro (Register)**  
  gestiona el alta de nuevos empleados en el sistema.

---

## estructura del proyecto

organizado segun el patron MVC:

- /models: logica de negocio y acceso a datos. 
- /controllers: gestion de peticiones y logica del sistema.
- /views: interfaz del usuario, organizada por modulo. 
- /config: configuracion de base de datos.

---

## Funcionalidades Clave

- CRUD completo para libros, autores, clientes y empleados.
- registro e inicio de sesion de empleados.
- gestion de prestamos con historial. 
- interfaz clara y funcional. 
- validación de integridad referencial en base de datos.

---

## Instalación y uso

1. **Descargar** la carpeta del repositorio de Git. 
Enlace: **https://github.com/kirito30547370/Libreria.git**

2. **Abrir** el proyecto en tu editor de codigo preferido.
    
3. **importar la base de datos**  
- el archivo 'bookshop.sql' contiene las tablas necesarias.  
- inserta las tablas en el mismo orden en que estan definidas para evitar errores.
 
4. **configurar la conexion a la base de datos** 
- Edita el archivo '/config/dataBase.php'. 
- Cambia los valores de:
- $dbHost: nombre del servidor.  
- $dbUser: usuario del servidor.
- $dbPass: contraseña del servidor.

5. **Ejecutar el sistema** en tu servidor local (ej. XAMPP) y acceder desde el navegador.

---

## proposito del proyecto

este sistema busca digitalizar el manejo de una libreria pequeña, permitiendo registrar libros, autores, clientes y prestamos de forma segura y eficiente. 
Evita la perdida de informacion y mejora la velocidad de consulta, reemplazando metodos manuales como el uso de cuadernos.

---

## analisis de requerimientos

### requerimientos funcionales

| codigo |                         requerimiento                                       |
|--------|-----------------------------------------------------------------------------|
| RF01   | el sistema debe permitir el inicio de sesion de usuarios(empleados)         |
| RF02   | el sistema debe permitir el registro de nuevos usuarios(empleados)          |
| RF03   | el sistema debe permitir registrar prestarios(clientes)                     |
| RF04   | el sistema debe permitir registrar, consultar, editar y eliminar libros     |
| RF05   | el sistema debe permitir registrar, consultar, editar y eliminar autores    |
| RF06   | el sistema debe permitir registrar, consultar, editar y eliminar prestarios |
| RF07   | el sistema debe mostrar un historial de prestamos realizados                |
| RF08   | el sistema debe permitir cerrar sesion de forma segura                      |

### requerimientos no funcionales

| codigo |                           requerimiento                                            |
|--------|------------------------------------------------------------------------------------|
| RNF01  | el sistema debe estar desarrollado con PHP y arquitectura MVC                      |
| RNF02  | la base de datos debe estar normalizada hasta la tercera forma (3FN)               |
| RNF03  | el sistema debe ejecutarse sobre Apache 2.4 y utilizar phpMyAdmin 4.8.4 o superior |
| RNF04  | la interfaz debe ser clara, funcional y accesible desde navegadores modernos       |
| RNF05  | el sistema debe ser facilmente mantenible y escalable                              |
| RNF06  | el sistema debe contar con documentación tecnica clara y comprensible              |

---

## Autor

Gabriel Cobo  
estudiante de ingenieria en sistemas.
proposito academico: proyecto para la gestion eficiente de una libreria pequeña.