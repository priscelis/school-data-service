<h2>Alumnos</h2>
<?php if(isset($mensaje)): ?>

    <strong><?= htmlspecialchars($mensaje) ?></strong>
<?php else:  ?>
    <table>

        <thead>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
        </thead>
        <tbody>
            <?php foreach($alumno as $alumno): ?>
            <tr>
                <td><?=  $alumno['id']?></td>
                <td><?=  $alumno['nombre']?></td>
                <td><?=  $alumno['apellido']?></td>
            </tr>

            <?php endforeach; ?>
           
        </tbody>
       
    </table>
      <?php endif; ?>
<?php 
require_once __DIR__ ."/../../controller/AlumnoController.php";
require_once __DIR__ ."/../../Model/AlumnoModel.php";

?>