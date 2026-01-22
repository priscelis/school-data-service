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
            error_log("Error en AlumnoModel listar" . $e->getMessage());
            return [];
        }
    }

    public static function crear(){
        // Traer las extensione para mostrar los errores
        try{
            $conexion = Conexion::conectar();
            $conexion->begin_transaction(); // Importante
            $sql = "INSERT INTO alumno(nombre,apellido) VALUES (?,?)";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("ss", $nombre, $apellido);
            $stmt->execute(); 
            $conexion->commit(); // Importante
            return true;

        }catch(Exception $e){
            $conexion->rollback(); // Deshacer todo
            error_log("Error al crear el alumno". $e -> getMessage());
        }
    }
}

?>


