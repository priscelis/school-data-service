<?php
require_once __DIR__ . "/../Model/CursoModel.php";

class CursoController {
    
    // Método GET - Listar cursos
    public static function listar() {
        $cursos = CursoModel::listar();
        $mensaje = empty($cursos) ? "No hay cursos registrados" : null;
        
        require_once __DIR__ . "/../views/curso/listar.php";
    }

    // Método POST - Crear curso
    public static function crear() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $codigo_curso = $_POST['codigo_curso'] ?? '';
            $nombre_curso = $_POST['nombre_curso'] ?? '';

            if($codigo_curso && $nombre_curso) {
                $resultado = CursoModel::crear($codigo_curso, $nombre_curso);
                
                if($resultado) {
                    echo "El curso se ha creado correctamente";
                } else {
                    echo "Error al crear el curso";
                }
            } else {
                echo "Todos los campos son obligatorios";
            }
        }
        
        require_once __DIR__ . "/../views/curso/crear.php";
    }

    // Método PUT - Editar curso
    public static function editar() {
        if($_SERVER['REQUEST_METHOD'] === 'PUT') {
            $input = file_get_contents('php://input');
            parse_str($input, $datos);
            
            $id = $datos['id'] ?? null;
            $codigo_curso = $datos['codigo_curso'] ?? '';
            $nombre_curso = $datos['nombre_curso'] ?? '';

            if($id && $codigo_curso && $nombre_curso) {
                $resultado = CursoModel::editar($id, $codigo_curso, $nombre_curso);
                
                if($resultado) {
                    echo "El curso se ha editado correctamente";
                } else {
                    echo "Error al editar el curso";
                }
            } else {
                echo "Todos los campos son obligatorios";
            }
        }
        
        require_once __DIR__ . "/../views/curso/editar.php";
    }

    // Método DELETE - Borrar curso
    public static function borrar() {
        if($_SERVER['REQUEST_METHOD'] === 'DELETE') {
            $input = file_get_contents('php://input');
            parse_str($input, $datos);
            $id = $datos['id'] ?? null;

            if($id) {
                $resultado = CursoModel::borrar($id);
                
                if($resultado) {
                    echo "El curso se ha borrado correctamente";
                } else {
                    echo "Error al borrar el curso";
                }
            } else {
                echo "ID no proporcionado";
            }
        }
        
        require_once __DIR__ . "/../views/curso/borrar.php";
    }
}
?>