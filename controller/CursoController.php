<?php
require_once __DIR__ . "/../Model/CursoModel.php";

class CursoController {
    
    // Listar cursos
    public static function listar() {
    
    $cursos = CursoModel::listar();
    $mensaje = empty($cursos) ? "No hay cursos registrados" : null;
    require_once __DIR__ . "/../views/curso/listar.php";
}

    // Crear curso
    public static function crear() {
    
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $codigo_curso = $_POST['codigo_curso'] ?? '';
            $nombre_curso = $_POST['nombre_curso'] ?? '';

            if ($codigo_curso && $nombre_curso) {
                $resultado = CursoModel::crear($codigo_curso, $nombre_curso);
                
                if ($resultado) {
                    $mensaje = " El curso se ha creado correctamente";
                    $tipo = 'success';
                } else {
                    $mensaje = "Error al crear el curso";
                    $tipo = 'danger';
                }
            } else {
                $mensaje = " Todos los campos son obligatorios";
                $tipo = 'warning';
            }
        }
        
        require_once __DIR__ . "/../views/curso/crear.php";
    }

    // Editar curso
    public static function editar() {
        $curso = null;
        
        $id_curso = $_GET['id_curso'] ?? null;
        
        if (!$id_curso) {
            header('Location: index.php?action=listarCursos');
            exit;
        }
        
        $curso = CursoModel::obtenerPorId($id_curso);
        
        if (!$curso) {
            $mensaje = "Curso no encontrado";
            $tipo = 'danger';
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $codigo_curso = $_POST['codigo_curso'] ?? '';
            $nombre_curso = $_POST['nombre_curso'] ?? '';
            
            if ($codigo_curso && $nombre_curso) {
                $resultado = CursoModel::editar($id_curso, $codigo_curso, $nombre_curso);
                
                if ($resultado) {
                    $mensaje = "✅ El curso se ha editado correctamente";
                    $tipo = 'success';
                    $curso = CursoModel::obtenerPorId($id_curso);
                } else {
                    $mensaje = "Error al editar el curso";
                    $tipo = 'danger';
                }
            } else {
                $mensaje = "Todos los campos son obligatorios";
                $tipo = 'warning';
            }
        } 
        require_once __DIR__ . "/../views/curso/editar.php";
    }

    // Borrar curso
    public static function borrar() {
        $id_curso = $_GET['id_curso'] ?? null;
        
        if ($id_curso) {
            $resultado = CursoModel::borrar($id_curso);
            
            if ($resultado) {
                header('Location: index.php?action=listarCursos&msg=deleted');
            } else {
                header('Location: index.php?action=listarCursos&msg=error');
            }
        } else {
            header('Location: index.php?action=listarCursos');
        }
        exit;
    }
}
?>