<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/../Model/AlumnoModel.php";
class AlumnoController {
    
    // Listar alumnos
    public static function listar() {
        $alumnos = AlumnoModel::listar();
        $mensaje = empty($alumnos) ? "No hay alumnos registrados" : null;

        require_once __DIR__ . "/../views/alumno/listar.php";
    }

    // Crear alumno
    public static function crear(){
    $mensaje = '';
  

    // PROCESAR EL FORMULARIO
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        
        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');

        if($nombre && $apellido){
            
            $resultado = AlumnoModel::crear($nombre, $apellido);
            
            
            if($resultado){

                exit();
            } else {
                $mensaje = " Error al crear el alumno";
            }
        } else {
            $mensaje = " Todos los campos son obligatorios";
        }
    }
    
    // MOSTRAR LA VISTA
    require_once __DIR__ . "/../views/alumno/crear.php";
}
    // Editar alumno
    // En AlumnoController.php
public static function editar(){
    $mensaje = null;
    $tipo = 'info';
    $alumno = null;
    
    // Obtener el ID del alumno a editar
    $id = $_GET['id'] ?? null;
    
    // Si no hay ID, redirigir o mostrar error
    if(!$id){
        header('Location: index.php?action=listar');
        exit;
    }
    
    // Obtener datos del alumno
    $alumno = AlumnoModel::obtenerPorId($id);
    
    if(!$alumno){
        $mensaje = "Alumno no encontrado";
        $tipo = 'danger';
    }
    
    // Procesar el formulario si es POST
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $nombre = $_POST['nombre'] ?? '';
        $apellido = $_POST['apellido'] ?? '';
        
        if($nombre && $apellido){
            $resultado = AlumnoModel::editar($id, $nombre, $apellido);
            
            if($resultado){
                $mensaje = "El alumno se ha editado correctamente";
                $tipo = 'success';
                // Actualizar datos del alumno mostrado
                $alumno = AlumnoModel::obtenerPorId($id);
            } else {
                $mensaje = "Error al editar el alumno";
                
            }
        } else {
            $mensaje = "Todos los campos son obligatorios";
         
        }
    }
    
    require_once __DIR__."/../views/alumno/editar.php";
}
    
    // Borrar alumno
    // Borrar alumno
public static function borrar(){
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $id = $_POST['id'] ?? null;

        if($id){
            $resultado = AlumnoModel::borrar($id); 
            
            if($resultado){
                // Redirigir con mensaje de éxito
                header('Location: ?action=listar&msg=deleted');
            } else {
                // Redirigir con mensaje de error
                header('Location: ?action=listar&msg=error');
            }
        } else {
            header('Location: ?action=listar&msg=no_id');
        }
        exit();
    }
}
}
?>