<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Curso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h3><i class="fas fa-edit"></i> Editar Curso</h3>
                    </div>
                    <div class="card-body">
                        
                        <?php if(isset($mensaje) && $mensaje): ?>
                            <div class="alert alert-<?= $tipo ?> alert-dismissible fade show">
                                <?= htmlspecialchars($mensaje) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($curso): ?>
                        <form method="POST" action="?action=editarCurso&id_curso=<?= $curso['id_curso'] ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-id-card"></i> ID
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       value="<?= htmlspecialchars($curso['id_curso']) ?>" 
                                       disabled>
                            </div>
                            
                            <div class="mb-3">
                                <label for="codigo_curso" class="form-label">
                                    <i class="fas fa-hashtag"></i> Código del Curso *
                                </label>
                                <input type="number" 
                                       class="form-control" 
                                       id="codigo_curso" 
                                       name="codigo_curso" 
                                       value="<?= htmlspecialchars($curso['codigo_curso']) ?>"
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
                                       value="<?= htmlspecialchars($curso['nombre_curso']) ?>"
                                       required>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-warning btn-lg">
                                    <i class="fas fa-save"></i> Guardar Cambios
                                </button>
                                <a href="?action=listarCursos" class="btn btn-primary">
                                    <i class="fas fa-arrow-left"></i> Volver a la Lista
                                </a>
                            </div>
                        </form>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> 
                                No se encontró el curso solicitado.
                            </div>
                            <a href="?action=listarCursos" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Volver a la Lista
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>