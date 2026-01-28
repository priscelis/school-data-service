<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Cursos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h3><i class="fas fa-book"></i> Lista de Cursos</h3>
                <a href="?action=crearCurso" class="btn btn-success">
                    <i class="fas fa-plus"></i> Nuevo Curso
                </a>
            </div>
            <div class="card-body">
                
                <?php if(isset($_GET['msg'])): ?>
                    <?php if($_GET['msg'] == 'deleted'): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            ✅ Curso eliminado correctamente
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php elseif($_GET['msg'] == 'error'): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            ❌ Error al eliminar el curso
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($mensaje): ?>
                    <div class="alert alert-info">
                        <?= htmlspecialchars($mensaje) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($cursos)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-primary">
                                <tr>
                                    <th>ID</th>
                                    <th>Código</th>
                                    <th>Nombre del Curso</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cursos as $curso): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($curso['id_curso']) ?></td>
                                        <td><span class="badge bg-info"><?= htmlspecialchars($curso['codigo_curso']) ?></span></td>
                                        <td><strong><?= htmlspecialchars($curso['nombre_curso']) ?></strong></td>
                                        <td>
                                            <a href="?action=editarCurso&id_curso=<?= $curso['id_curso'] ?>" 
   class="btn btn-sm btn-warning">
    <i class="fas fa-edit"></i> Editar
</a>
<a href="?action=borrarCurso&id_curso=<?= $curso['id_curso'] ?>" 
   class="btn btn-sm btn-danger"
   onclick="return confirm('¿Estás seguro de eliminar este curso?')">
    <i class="fas fa-trash"></i> Eliminar
</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <div class="mt-3">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Volver al Inicio
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>