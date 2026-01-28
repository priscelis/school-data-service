<?php 
require_once __DIR__ . "/controller/AlumnoController.php";
require_once __DIR__. "/controller/CursoController.php";

// Obtener la acción de la URL
$action = $_GET['action'] ?? 'home';

// Enrutamiento
switch($action) {
    case 'home':
        require_once __DIR__ . "/public/index.php";
        break;
    
    case 'listar':
        AlumnoController::listar();
        break;
    
    case 'crear':
        AlumnoController::crear();
        break;
    
    case 'editar':
        AlumnoController::editar();
        break;
    
    case 'borrar':
        AlumnoController::borrar();
        break;

    // ========== CURSOS ==========
    case 'listarCursos':
        CursoController::listar();
        break;
    
    case 'crearCurso':
        CursoController::crear();
        break;
    
    case 'editarCurso':
        CursoController::editar();
        break;
    
    case 'borrarCurso':
        CursoController::borrar();
        break;
    
    default:
        require_once __DIR__ . "/public/index.php";
        break;
}
?>