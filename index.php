<?php

require_once __DIR__."/../config/Database.php";
require_once __DIR__."/Model/AlumnoModel.php";

//echo "<h1>Al</h1>";

$conexion = conexion::conectar();
$alumno -> listar();

echo "<h1>Crear</h1>";
