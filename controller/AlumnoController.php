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
    public static function crear(){

        if($_SERVER['REQUEST_METHOD'] ==='POST'){
            $nombre = $_POST['nombre'] ?? '';
            $apellido = $_POST['apellido'] ?? '';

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
    // Modificar el alumno
    public static function editar(){
        if($_SERVER['REQUEST_METHOD'] === 'PUT'){
            
            $input =file_get_contents('php://input');
            parse_str($input, $datos);
            
            $id = $datos['id'] ?? null;
            $nombre = $datos['nombre'] ?? '';
            $apellido = $datos['apellido'] ?? '';

            if($id && $nombre && $apellido){
                AlumnoModel::editar($id, $nombre, $apellido);
                echo "El alumno de ha editado correctamnte";
            }else{
                echo "Todos los campos son obligatorios";
            }
            // Lo que se hace aqui es cargar este metodo a la vista
            require_once __DIR__ ."/../views/alumno/editar.php";
        }
    }
    // Borrar un Alumno
    public static function borrar(){
    if($_SERVER['REQUEST_METHOD'] === 'DELETE'){
        $input = file_get_contents('php://input');
        parse_str($input, $datos);
        $id = $datos['id'] ?? null;

        if ($id){
            AlumnoModel::borrar($id);
            echo "El alumno se ha borrado correctamente"; 
        }else{
            echo "Hubo un error al borrarlo, intenta de nuevo";
        }

        require_once __DIR__."/../views/alumno/borrar.php";
    }
    
    }
}


?>