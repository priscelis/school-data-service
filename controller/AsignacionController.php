<?php
require_once __DIR__ . "/../Model/AsignacionModel.php";
require_once __DIR__ . "/../Model/AlumnoModel.php";
require_once __DIR__ . "/../Model/CursoModel.php";

class AsignacionController {
    
    // Listar asignaciones
    public static function listar() {
        $asignaciones = AsignacionModel::listar();
        $mensaje = empty($asignaciones) ? "No hay asignaciones registradas" : null;
        
        require_once __DIR__ . "/../views/asignacion/listar.php";
    }

    // Crear asignación
    public static function crear() {
        $mensaje = null;
        $tipo = 'info';
        
        // Obtener listas de alumnos y cursos
        $alumnos = AlumnoModel::listar();
        $cursos = CursoModel::listar();
        
        // Procesar el formulario si es POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_alumno = $_POST['id_alumno'] ?? null;
            $id_curso = $_POST['id_curso'] ?? null;
            
            if ($id_alumno && $id_curso) {
                // Verificar si ya existe la asignación
                if (AsignacionModel::existeAsignacion($id_alumno, $id_curso)) {
                    $mensaje = "Este alumno ya está asignado a este curso";
                    $tipo = 'warning';
                } else {
                    // Crear la asignación
                    $resultado = AsignacionModel::crear($id_alumno, $id_curso);
                    
                    if ($resultado) {
                        $mensaje = "Asignación creada exitosamente";
                        $tipo = 'success';
                        // Recargar las listas para reflejar el cambio
                        $alumnos = AlumnoModel::listar();
                        $cursos = CursoModel::listar();
                    } else {
                        $mensaje = "Error al crear la asignación";
                        $tipo = 'danger';
                    }
                }
            } else {
                $mensaje = "Debe seleccionar un alumno y un curso";
                $tipo = 'warning';
            }
        }
        
        // Mostrar la vista
        require_once __DIR__ . "/../views/asignacion/crear.php";
    }

    // Borrar asignación
    public static function borrar() {
        $id_alumno = $_GET['id_alumno'] ?? null;
        $id_curso = $_GET['id_curso'] ?? null;
        
        if ($id_alumno && $id_curso) {
            $resultado = AsignacionModel::borrar($id_alumno, $id_curso);
            
            if ($resultado) {
                header('Location: index.php?action=listarAsignaciones&msg=deleted');
            } else {
                header('Location: index.php?action=listarAsignaciones&msg=error');
            }
        } else {
            header('Location: index.php?action=listarAsignaciones');
        }
        exit;
    }

    // Ver cursos de un alumno
    public static function cursosDeAlumno() {
        $id_alumno = $_GET['id_alumno'] ?? null;
        
        if (!$id_alumno) {
            header('Location: index.php?action=listar');
            exit;
        }
        
        $alumno = AlumnoModel::obtenerPorId($id_alumno);
        $cursos = AsignacionModel::obtenerCursosDeAlumno($id_alumno);
        
        require_once __DIR__ . "/../views/asignacion/cursos_alumno.php";
    }

    // Ver alumnos de un curso
    public static function alumnosDeCurso() {
        $id_curso = $_GET['id_curso'] ?? null;
        
        if (!$id_curso) {
            header('Location: index.php?action=listarCursos');
            exit;
        }
        
        $curso = CursoModel::obtenerPorId($id_curso);
        $alumnos = AsignacionModel::obtenerAlumnosDeCurso($id_curso);
        
        require_once __DIR__ . "/../views/asignacion/alumnos_curso.php";
    }
}
?>