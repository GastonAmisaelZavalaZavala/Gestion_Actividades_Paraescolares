<?php
include("../conexion.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM banda_reglamentaria WHERE id = $id";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $nombre = $row['Nombre'];
        $matricula = isset($row['Matricula']) ? $row['Matricula'] : '';
        $semgrup = $row['Semestre_y_Grupo'];
        $especialidad = $row['Especialidad'];
    }
}

if (isset($_POST['update'])) {
    $id = $_GET['id'];
    $nombre = $_POST['Nombre'];
    $matricula = $_POST['Matricula'];
    $semgrup = $_POST['Semestre_y_Grupo'];
    $especialidad = $_POST['Especialidad'];

    $query = "UPDATE banda_reglamentaria SET Nombre = '$nombre', Matricula = '$matricula', Semestre_y_grupo = '$semgrup', Especialidad = '$especialidad' WHERE id = $id";
    mysqli_query($conn, $query);
    $_SESSION['message'] = 'Tarea actualizada con exito';
    $_SESSION['message_type'] = 'success';
    header("Location: index.php");
    exit();
}
?>

<?php
if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'maestro') {
    include("incluves/header2.php");
} else {
    include("incluves/header.php");
}
?>

<div class="container p-4">
    <div class="row">
        <div class="col-md-4 mx-auto">
            <div class="card card-body">
                <form action="edit.php?id=<?= $_GET['id'] ?>" method="POST">
                    <div class="form-group mb-3">
                        <input type="text" name="Nombre" value="<?= $nombre ?>" class="form-control" placeholder="Nombre del alumno">
                    </div>
                    <div class="form-group mb-3">
                        <input type="text" name="Matricula" value="<?= $matricula ?>" class="form-control" placeholder="Número de Matrícula">
                    </div>
                    <div class="form-group mb-3">
                        <select name="Semestre_y_Grupo" class="form-select" placeholder="Especialidad" required>
                            <option value="1ro A" <?= $semgrup == '1ro A' ? 'selected' : '' ?>>1ro A</option>
                            <option value="1ro B" <?= $semgrup == '1ro B' ? 'selected' : '' ?>>1ro B</option>
                            <option value="1ro C" <?= $semgrup == '1ro C' ? 'selected' : '' ?>>1ro C</option>
                            <option value="1ro D" <?= $semgrup == '1ro D' ? 'selected' : '' ?>>1ro D</option>
                            <option value="1ro E" <?= $semgrup == '1ro E' ? 'selected' : '' ?>>1ro E</option>
                            <option value="1ro F" <?= $semgrup == '1ro F' ? 'selected' : '' ?>>1ro F</option>
                            <option value="1ro G" <?= $semgrup == '1ro G' ? 'selected' : '' ?>>1ro G</option>
                            <option value="1ro H" <?= $semgrup == '1ro H' ? 'selected' : '' ?>>1ro H</option>
                            <option value="1ro I" <?= $semgrup == '1ro I' ? 'selected' : '' ?>>1ro I</option>
                            <option value="2do A" <?= $semgrup == '2do A' ? 'selected' : '' ?>>2do A</option>
                            <option value="2do B" <?= $semgrup == '2do B' ? 'selected' : '' ?>>2do B</option>
                            <option value="2do C" <?= $semgrup == '2do C' ? 'selected' : '' ?>>2do C</option>
                            <option value="2do D" <?= $semgrup == '2do D' ? 'selected' : '' ?>>2do D</option>
                            <option value="3ro A" <?= $semgrup == '3ro A' ? 'selected' : '' ?>>3ro A</option>
                            <option value="3ro B" <?= $semgrup == '3ro B' ? 'selected' : '' ?>>3ro B</option>
                            <option value="3ro C" <?= $semgrup == '3ro C' ? 'selected' : '' ?>>3ro C</option>
                            <option value="3ro D" <?= $semgrup == '3ro D' ? 'selected' : '' ?>>3ro D</option>
                            <option value="4to A" <?= $semgrup == '4to A' ? 'selected' : '' ?>>4to A</option>
                            <option value="4to B" <?= $semgrup == '4to B' ? 'selected' : '' ?>>4to B</option>
                            <option value="4to C" <?= $semgrup == '4to C' ? 'selected' : '' ?>>4to C</option>
                            <option value="4to D" <?= $semgrup == '4to D' ? 'selected' : '' ?>>4to D</option>
                            <option value="5to A" <?= $semgrup == '5to A' ? 'selected' : '' ?>>5to A</option>
                            <option value="5to B" <?= $semgrup == '5to B' ? 'selected' : '' ?>>5to B</option>
                            <option value="5to C" <?= $semgrup == '5to C' ? 'selected' : '' ?>>5to C</option>
                            <option value="5to D" <?= $semgrup == '5to D' ? 'selected' : '' ?>>5to D</option>
                            <option value="6to A" <?= $semgrup == '6to A' ? 'selected' : '' ?>>6to A</option>
                            <option value="6to B" <?= $semgrup == '6to B' ? 'selected' : '' ?>>6to B</option>
                            <option value="6to C" <?= $semgrup == '6to C' ? 'selected' : '' ?>>6to C</option>
                            <option value="6to D" <?= $semgrup == '6to D' ? 'selected' : '' ?>>6to D</option>                         
              </select>
                    </div>
                    <div class="form-group mb-3">
                        <select name="Especialidad" class="form-select" placeholder="Especialidad" required>
                            <option value="Agropecuario" <?= $especialidad == 'Agropecuario' ? 'selected' : '' ?>>Agropecuario</option>
                            <option value="Bachillerato Tecnológico" <?= $especialidad == 'Bachillerato Tecnológico' ? 'selected' : '' ?>>Bachillerato Tecnológico</option>
                            <option value="Contabilidad" <?= $especialidad == 'Contabilidad' ? 'selected' : '' ?>>Contabilidad</option>
                            <option value="Explotación Ganadera" <?= $especialidad == 'Explotación Ganadera' ? 'selected' : '' ?>>Explotación Ganadera</option>
                            <option value="Ofimática" <?= $especialidad == 'Ofimática' ? 'selected' : '' ?>>Ofimática</option>
                            <option value="Producción Industria de Alimentos" <?= $especialidad == 'Producción Industrial de Alimentos' ? 'selected' : '' ?>>P.I.A</option>
                        </select>
                    </div>
                    <button class="btn btn-success w-100" name="update">Actualizar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("incluves/footer.php"); ?>