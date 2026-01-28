<?php
require_once __DIR__ ."/../config/Database.php";

class CursoModel {
    
    // Listar todos los cursos
    public static function listar() {
        try {
             $conexion = Conexion::conectar();
            $sql = "SELECT * FROM curso ORDER BY id_curso DESC";
            $stmt = $conexion->prepare($sql);
            $stmt->execute();
            $resultado = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); 
            return $resultado;
        } catch (mysqli_sql_exception $e) {
           $e->getMessage();
            error_log("Error en CursoModel listar: " . $e->getMessage());
            return [];
        }
    }
   
    // Obtener un curso por ID
    public static function obtenerPorId($id_curso) {
        try {
            $conexion = Conexion::conectar();
            $sql = "SELECT * FROM curso WHERE id_curso = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("i", $id_curso);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            error_log("Error en CursoModel obtenerPorId: " . $e->getMessage());
            return null;
        }
    }

    // Crear un curso
    public static function crear($codigo_curso, $nombre_curso) { 
        try {
            $conexion = Conexion::conectar();
            $conexion->begin_transaction();
            $sql = "INSERT INTO curso(codigo_curso, nombre_curso) VALUES (?, ?)";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("is", $codigo_curso, $nombre_curso);
            $stmt->execute();
            $conexion->commit();
            return true;
        } catch (Exception $e) {
            $conexion->rollback();
            error_log("Error al crear el curso: " . $e->getMessage());
            return false;
        }
    }

    // Editar un curso
    public static function editar($id_curso, $codigo_curso, $nombre_curso) {
        try {
            $conexion = Conexion::conectar();
            $conexion->begin_transaction();
            $sql = "UPDATE curso SET codigo_curso = ?, nombre_curso = ? WHERE id_curso = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("isi", $codigo_curso, $nombre_curso, $id_curso);
            $stmt->execute();
            $conexion->commit();
            return true;
        } catch (Exception $e) {
            $conexion->rollback();
            error_log("Error al editar el curso: " . $e->getMessage());
            return false;
        }
    }

    // Borrar un curso
    public static function borrar($id_curso) {
        try {
            $conexion = Conexion::conectar();
            $conexion->begin_transaction();
            $sql = "DELETE FROM curso WHERE id_curso = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("i", $id_curso);
            $stmt->execute();
            $conexion->commit();
            return true;
        } catch (Exception $e) {
            $conexion->rollback();
            error_log("Error al borrar el curso: " . $e->getMessage());
            return false;
        }
    }
}

?>