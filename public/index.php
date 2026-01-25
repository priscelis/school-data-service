<?php
require_once __DIR__ . "/../config/Database.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Microservicio de Alumnos</title>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-gradient bg-danger py-3">
    <div class="container-fluid">
        <!-- Logo/Marca -->
        <a class="navbar-brand" href="index.php">Servicio</a>
        
        <!-- Botón hamburguesa para móvil -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Contenido del menú (se colapsa en móvil) -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="ms-auto d-flex flex-column flex-lg-row gap-2 p-3 p-lg-0">
                <button class="btn btn-primary" type="button">Alumnos</button>
                <button class="btn btn-primary" type="button">Cursos</button>
                <button class="btn btn-primary" type="button">Ver lista fusionada</button>
            </div>
        </div>
    </div>
</nav>
</div>
         
  
<!-- Menu con las opciones -->
<div class="container mt-5">
    <h1 class="text-center mb-4">Alumnos</h1>
    
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card text-center h-100">
                <div class="card-body">
                    <h2>📋</h2>
                    <h5 class="card-title">Ver Alumnos</h5>
                    <p class="card-text">Consulta la lista completa</p>
                    <a href="index.php?action=lista" class="btn btn-primary">Ir</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card text-center h-100">
                <div class="card-body">
                    <h2>➕</h2>
                    <h5 class="card-title">Nuevo Alumno</h5>
                    <p class="card-text">Registra un nuevo alumno</p>
                    <a href="index.php?action=crear" class="btn btn-success">Crear</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-center h-100">
                <div class="card-body">
                    <h2>➕</h2>
                    <h5 class="card-title">Nuevo Alumno</h5>
                    <p class="card-text">Añadir una asignatura
                    </p>
                    <a href="index.php?action=crear" class="btn btn-success">Crear</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-center h-100">
                <div class="card-body">
                    <h2>➕</h2>
                    <h5 class="card-title">Nuevo Alumno</h5>
                    <p class="card-text">Borrar un alumno</p>
                    <a href="index.php?action=crear" class="btn btn-success">Crear</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Otro menu para los cursos -->

<div class="container mt-5">
    <h1 class="text-center mb-4">Cursos </h1>
    
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card text-center h-100">
                <div class="card-body">
                    <h2>📋</h2>
                    <h5 class="card-title">Ver Alumnos</h5>
                    <p class="card-text">Consulta la lista completa</p>
                    <a href="index.php?action=lista" class="btn btn-primary">Ir</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card text-center h-100">
                <div class="card-body">
                    <h2>➕</h2>
                    <h5 class="card-title">Nuevo Alumno</h5>
                    <p class="card-text">Registra un nuevo alumno</p>
                    <a href="index.php?action=crear" class="btn btn-success">Crear</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-center h-100">
                <div class="card-body">
                    <h2>➕</h2>
                    <h5 class="card-title">Nuevo Alumno</h5>
                    <p class="card-text">Añadir una asignatura
                    </p>
                    <a href="index.php?action=crear" class="btn btn-success">Crear</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-center h-100">
                <div class="card-body">
                    <h2>➕</h2>
                    <h5 class="card-title">Nuevo Alumno</h5>
                    <p class="card-text">Borrar un alumno</p>
                    <a href="index.php?action=crear" class="btn btn-success">Crear</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Se le agrega para que funcione la hamurguesa de la barra de navegacion-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>