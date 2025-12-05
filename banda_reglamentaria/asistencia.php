<?php
include("../conexion.php");
$club = 'banda_reglamentaria';
$total_sesiones = 15;

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// Código de limpieza de asistencias (igual que antes)
$ids = [];
$res = mysqli_query($conn, "SELECT id FROM banda_reglamentaria");
while ($r = mysqli_fetch_assoc($res)) {
    $ids[] = $r['id'];
}
if (count($ids) > 0) {
    $ids_str = implode(',', $ids);
    mysqli_query($conn, "DELETE FROM asistencias_banda_reglamentaria WHERE club='$club' AND alumno_id NOT IN ($ids_str)");
} else {
    mysqli_query($conn, "DELETE FROM asistencias_banda_reglamentaria WHERE club='$club'");
}

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['asistencia'])) {
    foreach ($_POST['asistencia'] as $id => $sesiones) {
        $campos = [];
        for ($sesion = 1; $sesion <= $total_sesiones; $sesion++) {
            $valor = (isset($sesiones[$sesion]) && $sesiones[$sesion] == '1') ? 1 : 0;
            $campos[] = "clase_$sesion = $valor";
        }
        $sql_update = "UPDATE asistencias_banda_reglamentaria SET " . implode(',', $campos) . " WHERE alumno_id=$id AND club='$club'";
        mysqli_query($conn, $sql_update);
        if (mysqli_affected_rows($conn) == 0) {
            $columnas = implode(',', array_map(fn($n) => "clase_$n", range(1, $total_sesiones)));
            $valores = [];
            $updates = [];
            for ($sesion = 1; $sesion <= $total_sesiones; $sesion++) {
                $valor = (isset($sesiones[$sesion]) && $sesiones[$sesion] == '1') ? 1 : 0;
                $valores[] = $valor;
                $updates[] = "clase_$sesion = $valor";
            }
            $sql = "INSERT INTO asistencias_banda_reglamentaria (alumno_id, club, $columnas) VALUES ($id, '$club', " . implode(',', $valores) . ")
                    ON DUPLICATE KEY UPDATE " . implode(',', $updates);
            mysqli_query($conn, $sql);
        }
    }

    // Mensaje para mostrar y redirigir
    $mensaje = "¡Asistencias guardadas!";
}
?>
<?php
if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'maestro') {
    include("incluves/header2.php");
} else {
    include("incluves/header.php");
}
?>


<div class="container py-5">
    <h3 class="mb-4">Pase de lista - Banda Reglamentaria</h3>

    <?php if ($mensaje): ?>
        <script>
            alert("<?= $mensaje ?>");
            window.location.href = "index.php"; // redirige automáticamente
        </script>
    <?php endif; ?>

    <form method="POST">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-marino">
                    <tr>
                        <th>Nombre</th>
                        <th>Semestre y Grupo</th>
                        <th>Especialidad</th>
                        <?php for ($i = 1; $i <= $total_sesiones; $i++): ?>
                            <th>Clase <?= $i ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM banda_reglamentaria");
                    while ($row = mysqli_fetch_assoc($result)):
                        $asis = [];
                        $resAsis = mysqli_query($conn, "SELECT * FROM asistencias_banda_reglamentaria WHERE alumno_id={$row['id']} AND club='$club' LIMIT 1");
                        if ($a = mysqli_fetch_assoc($resAsis)) {
                            for ($sesion = 1; $sesion <= $total_sesiones; $sesion++) {
                                $asis[$sesion] = $a["clase_$sesion"];
                            }
                        }
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['Nombre']) ?></td>
                        <td><?= htmlspecialchars($row['Semestre_y_Grupo']) ?></td>
                        <td><?= htmlspecialchars($row['Especialidad']) ?></td>
                        <?php for ($sesion = 1; $sesion <= $total_sesiones; $sesion++): ?>
                        <td class="text-center">
                            <input type="checkbox" name="asistencia[<?= $row['id'] ?>][<?= $sesion ?>]" value="1" <?= (isset($asis[$sesion]) && $asis[$sesion]) ? 'checked' : '' ?>>
                        </td>
                        <?php endfor; ?>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <button type="submit" class="btn btn-navy btn-sm" title="Guardar asistencias">
            <i class="fa-solid fa-list-check"></i> Guardar asistencias y volver
        </button>
    </form>
</div>

<?php include("incluves/footer.php"); ?>
