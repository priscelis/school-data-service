<?php

require_once __DIR__ ."/../config/Database.php";

class AlumnoModel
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
             $e->getMessage();
            return [];
        }
    }

    public static function crear($nombre, $apellido)
{
    try {
        $conexion = Conexion::conectar();
        $conexion->begin_transaction();
        $sql = "INSERT INTO alumno(nombre, apellido) VALUES (?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ss", $nombre, $apellido);
        $stmt->execute();
        $id_insertado = $stmt->insert_id;
        $conexion->commit();
        $stmt->close();
        $conexion->close();
        return true;

    } catch(Exception $e) { 
        error_log("Mensaje: " . $e->getMessage());
        
        if(isset($conexion)){
            $conexion->rollback();
            
        }
        return false;
    }
}
    // Editar un alumno
    public static function editar($id, $nombre, $apellido){
        try{
            // Conexion de la base de datos
            $conexion = Conexion::conectar();
            $conexion-> begin_transaction();
            $sql = "UPDATE alumno SET nombre = ?, apellido = ? WHERE id = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("ssi",  $nombre, $apellido,$id); // Tine que ser al orden en donde esta la sentencia sql
            $stmt->execute();
            $conexion->commit();
            return true; 

        }catch(Exception $e){
            $conexion->rollback();
            error_log("Error al editar el alumno: " . $e->getMessage());
            return false;
        }
    }

    // Obtener un alumno
    
public static function obtenerPorId($id){
    try {
        $conexion = Conexion::conectar();
        $sql = "SELECT * FROM alumno WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();
        return $resultado;
    } catch (mysqli_sql_exception $e) {
        error_log("Error en AlumnoModel obtenerPorId: " . $e->getMessage());
        return null;
    }
}
    // Borrar un alumno
    public static function borrar($id){
        try{
            $conexion = Conexion::conectar();
            $conexion-> begin_transaction();
            $sql = "DELETE FROM alumno WHERE id = ?";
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


