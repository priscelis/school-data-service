<?php
require_once __DIR__ . "/../Model/AlumnoModel.php";

class AlumnoController {
    // Metodo get
    public static function listar() {
        $alumnos = AlumnoModel::listar();
        $mensaje = empty($alumnos) ? "No hay alumnos registrados" : null;

        require_once __DIR__ . "/../views/alumno/listar.php";
    }

    // Metodo crear
    public function crear(){

        if($_SERVER['REQUEST_METHOD'] ==='POST'){
            $nombre = $_POST['nombre'] ?? '';
            $apellido = $_POST['nombre'] ?? '';

            if($nombre && $apellido){
                var_dump($_POST);
                AlumnoModel::crear($nombre, $apellido);
                echo"El alumno se ha creado correctamente";
            }else{
                echo"Todos los campos son obligatorios";
            }
            require_once __DIR__."/../views/alumno/crear.php";
        } 
    }
}






//     public function index(){
//         $alumno = AlumnoModel::obtenertodos();

//         require_once"./views/alumno/index.php";
//         }

//     public static fucntion crear(){
//         require_once"./views/alumno/crear.php";

//         $curso = CursoModel::obtenerTodos(); 
// # Metodo POST EN PHP
//         if($_POST){
//            $nombre = $_POST['nombre'];
//            $apellido = $_POST['apellido'];
//            $curso = $_POST['curso'];

//             AlumnoModel::crear($nombre,$apellido,$curso);
//             header("location: index.php"); # redirigir la pagina
//             exit; 
//         }

    
    // Modificar el alumno
    // Borrar un Alumno
    // Ver un alumno


?>