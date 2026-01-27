<?php

require_once __DIR__ ."/../config/Database.php";

class CursoModel
{ // Modelo de Alumnos.
    public static function listar()
    {

        try {
            // Sentencias preparadas 
            $conexion = Conexion::conectar();
            $sql = "SELECT * FROM alumno";
            $stmt = $conexion->prepare($sql);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            error_log("Error en AlumnoModel listar" . $e->getMessage());
            return [];
        }
    }

    public static function crear(){
        // Traer las extensione para mostrar los errores
        try{
            $conexion = Conexion::conectar();
            $conexion->begin_transaction(); // Importante
            $sql = "INSERT INTO curso(codigo_curso,nombre_curso) VALUES (?,?)";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("is", $codigo_curso,
            $nombre_curso);
            $stmt->execute(); 
            $conexion->commit(); // Importante
            return true;

        }catch(Exception $e){
            $conexion->rollback(); // Deshacer todo
            error_log("Error al crear el alumno". $e -> getMessage());
            return false;
        }
    }
    // Editar un alumno
    public static function editar($id, $codigo_curso, $nombre_curso){
        try{
            // Conexion de la base de datos
            $conexion = Conexion::conectar();
            $conexion-> begin_transaction();
            $sql = "UPDATE curso SET codigo_curso = ?, nombre_curso = ? WHERE id = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("ssi", $codigo_curso,$nombre_curso, $id); // Tine que ser al orden en donde esta la sentencia sql
            $stmt->execute();
            $conexion->commit();
            return true; 

        }catch(Exception $e){
            $conexion->rollback();
            error_log("Error al editar el alumno: " . $e->getMessage());
            return false;
        }
    }
    // Borrar un alumno
    public static function borrar($id){
        try{
            $conexion = Conexion::conectar();
            $conexion-> begin_transaction();
            $sql = "DELETE FROM curso WHERE id = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("i", $id); 
            $stmt->execute();
            $conexion->commit();
            return true; 

        }catch(Exception $e){
            $conexion->rollback();
            error_log("Error al borrar el alumno: " .$e->getMessage());
            return false; 
        }

    }
}

?>