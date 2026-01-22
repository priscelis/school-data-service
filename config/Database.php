<?php
class Conexion {

    public static function conectar() {
        try {
            // mysqli (no mysql) - Constructor: host, usuario, contraseña, base_datos, puerto
            $conexion = new mysqli("localhost", "root", "", "daw", 3307);
            
            // Establecer charset
            $conexion->set_charset("utf8mb4");
            
            // Verificar si hay error de conexión
            if ($conexion->connect_error) {
                throw new mysqli_sql_exception("Error de conexión: " . $conexion->connect_error);
            }
            
            return $conexion;
            
        } catch (mysqli_sql_exception $e) {
            error_log("Error en Conexion::conectar() - " . $e->getMessage());
            throw $e; // Re-lanzar la excepción para que la maneje quien llame
        }
    }
}