<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Curso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h3><i class="fas fa-plus-circle"></i> Crear Nuevo Curso</h3>
                    </div>
                    <div class="card-body">
                        
                        <?php if(isset($mensaje) && $mensaje): ?>
                            <div class="alert alert-<?= $tipo ?> alert-dismissible fade show">
                                <?= htmlspecialchars($mensaje) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="?action=crearCurso">
                            
                            <div class="mb-3">
                                <label for="codigo_curso" class="form-label">
                                    <i class="fas fa-hashtag"></i> Código del Curso *
                                </label>
                                <input type="number" 
                                       class="form-control" 
                                       id="codigo_curso" 
                                       name="codigo_curso" 
                                       placeholder="Ej: 101"
                                       required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="nombre_curso" class="form-label">
                                    <i class="fas fa-book"></i> Nombre del Curso *
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nombre_curso" 
                                       name="nombre_curso" 
                                       placeholder="Ej: Matemáticas Avanzadas"
                                       required>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-save"></i> Guardar Curso
                                </button>
                                <a href="?action=listarCursos" class="btn btn-primary">
                                    <i class="fas fa-list"></i> Ver Lista de Cursos
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>