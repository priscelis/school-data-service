<?php

require_once __DIR__ ."/../config/Database.php";

class AsignacionModel {
    
    // Listar todas las asignaciones con información de alumno y curso
    public static function listar() {
        try {
            $conexion = Conexion::conectar();
            $sql = "SELECT 
                        ac.id_alumno,
                        ac.id_curso,
                        a.nombre AS nombre_alumno,
                        a.apellido AS apellido_alumno,
                        c.codigo_curso,
                        c.nombre_curso
                    FROM alumno_curso ac
                    INNER JOIN alumno a ON ac.id_alumno = a.id
                    INNER JOIN curso c ON ac.id_curso = c.id_curso
                    ORDER BY a.apellido, a.nombre, c.nombre_curso";
            
            $stmt = $conexion->prepare($sql);
            $stmt->execute();
            
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            error_log("Error en AsignacionModel listar: " . $e->getMessage());
            return [];
        }
    }

    // Verificar si ya existe una asignación
    public static function existeAsignacion($id_alumno, $id_curso) {
        try {
            $conexion = Conexion::conectar();
            $sql = "SELECT COUNT(*) as total FROM alumno_curso 
                    WHERE id_alumno = ? AND id_curso = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("ii", $id_alumno, $id_curso);
            $stmt->execute();
            
            $resultado = $stmt->get_result()->fetch_assoc();
            return $resultado['total'] > 0;
        } catch (mysqli_sql_exception $e) {
            error_log("Error en AsignacionModel existeAsignacion: " . $e->getMessage());
            return false;
        }
    }

    // Crear una asignación
    public static function crear($id_alumno, $id_curso) {
        try {
            $conexion = Conexion::conectar();
            $conexion->begin_transaction();
            
            $sql = "INSERT INTO alumno_curso (id_alumno, id_curso) VALUES (?, ?)";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("ii", $id_alumno, $id_curso);
            $stmt->execute();
            
            $conexion->commit();
            return true;
        } catch (Exception $e) {
            $conexion->rollback();
            error_log("Error al crear la asignación: " . $e->getMessage());
            return false;
        }
    }

    // Borrar una asignación
    public static function borrar($id_alumno, $id_curso) {
        try {
            $conexion = Conexion::conectar();
            $conexion->begin_transaction();
            
            $sql = "DELETE FROM alumno_curso WHERE id_alumno = ? AND id_curso = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("ii", $id_alumno, $id_curso);
            $stmt->execute();
            
            $conexion->commit();
            return true;
        } catch (Exception $e) {
            $conexion->rollback();
            error_log("Error al borrar la asignación: " . $e->getMessage());
            return false;
        }
    }

    // Obtener todos los cursos de un alumno
    public static function obtenerCursosDeAlumno($id_alumno) {
        try {
            $conexion = Conexion::conectar();
            $sql = "SELECT c.* 
                    FROM curso c
                    INNER JOIN alumno_curso ac ON c.id_curso = ac.id_curso
                    WHERE ac.id_alumno = ?
                    ORDER BY c.nombre_curso";
            
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("i", $id_alumno);
            $stmt->execute();
            
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            error_log("Error en AsignacionModel obtenerCursosDeAlumno: " . $e->getMessage());
            return [];
        }
    }

    // Obtener todos los alumnos de un curso
    public static function obtenerAlumnosDeCurso($id_curso) {
        try {
            $conexion = Conexion::conectar();
            $sql = "SELECT a.id as id_alumno, a.nombre, a.apellido, a.edad
                    FROM alumno a
                    INNER JOIN alumno_curso ac ON a.id = ac.id_alumno
                    WHERE ac.id_curso = ?
                    ORDER BY a.apellido, a.nombre";
            
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("i", $id_curso);
            $stmt->execute();
            
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            error_log("Error en AsignacionModel obtenerAlumnosDeCurso: " . $e->getMessage());
            return [];
        }
    }

    // Contar cuántos alumnos tiene un curso
    public static function contarAlumnosPorCurso($id_curso) {
        try {
            $conexion = Conexion::conectar();
            $sql = "SELECT COUNT(*) as total FROM alumno_curso WHERE id_curso = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("i", $id_curso);
            $stmt->execute();
            
            $resultado = $stmt->get_result()->fetch_assoc();
            return $resultado['total'];
        } catch (mysqli_sql_exception $e) {
            error_log("Error en AsignacionModel contarAlumnosPorCurso: " . $e->getMessage());
            return 0;
        }
    }

    // Contar cuántos cursos tiene un alumno
    public static function contarCursosPorAlumno($id_alumno) {
        try {
            $conexion = Conexion::conectar();
            $sql = "SELECT COUNT(*) as total FROM alumno_curso WHERE id_alumno = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("i", $id_alumno);
            $stmt->execute();
            
            $resultado = $stmt->get_result()->fetch_assoc();
            return $resultado['total'];
        } catch (mysqli_sql_exception $e) {
            error_log("Error en AsignacionModel contarCursosPorAlumno: " . $e->getMessage());
            return 0;
        }
    }
}

?>