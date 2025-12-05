<?php include("../conexion.php"); 
$club = 'banda_reglamentaria';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'maestro') {
    include("incluves/header2.php");
} else {
    include("incluves/header.php");
}
?>

<div class="container py-5">
  <div class="row">
    <!-- Formulario de Registro -->
    <div class="col-md-4 mb-4">
      <?php if (isset($_SESSION['message'])) { ?>
        <div class="alert alert-<?= $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
          <?= $_SESSION['message'] ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php 
  unset($_SESSION['message']); 
  unset($_SESSION['message_type']); 
} ?>

      <div class="card border-succes shadow">
        <div class="card-header bg-success text-white text-center">
          <strong>Registrar en Banda Reglamentaria</strong>
        </div>
        <div class="card-body">
          <form action="save_task.php" method="POST">
            <div class="form-group mb-3">
              <input type="text" name="Nombre" class="form-control" placeholder="Nombre del alumno" autofocus>
            </div>
            <div class="form-group mb-3">
              <input type="text" name="Matricula" class="form-control" placeholder="Número de Matrícula">
            </div>
            <div class="form-group mb-3">
              <select name="Semestre_y_Grupo" class="form-select" placeholder="Semestre y Grupo" required>
                <option value="">Selecciona el semestre y grupo</option>
                <option value="1ro A">1ro A</option>
                <option value="1ro B">1ro B</option>
                <option value="1ro C">1ro C</option>
                <option value="1ro D">1ro D</option>
                <option value="1ro E">1ro E</option>
                <option value="1ro F">1ro F</option>
                <option value="1ro G">1ro G</option>
                <option value="1ro H">1ro H</option>
                <option value="1ro I">1ro I</option>
                <option value="2do A">2do A</option>
                <option value="2do B">2do B</option>
                <option value="2do C">2do C</option>
                <option value="2do D">2do D</option>
                <option value="3ro A">3ro A</option>
                <option value="3ro B">3ro B</option>
                <option value="3ro C">3ro C</option>
                <option value="3ro D">3ro D</option>
                <option value="4to A">4to A</option>
                <option value="4to B">4to B</option>
                <option value="4to C">4to C</option>
                <option value="4to D">4to D</option>
                <option value="5to A">5to A</option>
                <option value="5to B">5to B</option>
                <option value="5to C">5to C</option>
                <option value="5to D">5to D</option>
                <option value="6to A">6to A</option>
                <option value="6to B">6to B</option>
                <option value="6to C">6to C</option>
                <option value="6to D">6to D</option>
              </select>
            </div>
            <div class="form-group mb-3">
              <select name="Especialidad" class="form-select" placeholder="Especialidad" required>
                <option value="select">Selecciona la especialidad</option>
                <option value="Agropecuario">Agropecuario</option>
                <option value="Bachillerato Tecnológico">Bachillerato Tecnológico</option>
                <option value="Contabilidad">Contabilidad</option>
                <option value="Explotación Ganadera">Explotación Ganadera</option>
                <option value="Ofimática">Ofimática</option>
                <option value="Producción Industrial de Alimentos">P.I.A</option>
              </select>
            </div>
            <input type="submit" class="btn btn-success w-100" name="save_task" value="Guardar registro">         
          </form>
        </div>
      </div>
      <!-- Botones extra -->
<div class="container mt-3">
  <div class="row g-2 justify-content-center">
    <!-- Fila 1 -->
    <div class="col-6 text-center">
      <a href="importar_lista.php" class="btn btn-navy btn-sm w-100" title="Importar lista">
        <i class="fa-solid fa-file-import"></i> Importar
      </a>
    </div>
    <div class="col-6 text-center">
      <a href="exportar_lista.php" class="btn btn-navy btn-sm w-100" title="Exportar lista">
        <i class="fa-solid fa-file-export"></i> Exportar
      </a>
    </div>

    <!-- Fila 2 -->
    <div class="col-6 text-center">
      <a href="asistencia.php" class="btn btn-navy btn-sm w-100" title="Asistencia">
        <i class="fa-solid fa-user-check"></i> Asistencia
      </a>
    </div>
    <div class="col-6 text-center">
      <a href="limpiar_lista.php" class="btn btn-navy btn-sm w-100" title="Limpiar lista"
         onclick="return confirm('¿Estás seguro de que deseas eliminar toda la lista y las asistencias?');">
        <i class="fa-solid fa-trash"></i> Limpiar
      </a>
    </div>
  </div>
</div>
    </div>

    <!-- Tabla y Buscador -->
    <div class="col-md-8">
      <!-- Formulario de búsqueda -->
      <form method="GET" class="mb-3">
        <div class="input-group shadow-sm">
          <input type="text" name="search" class="form-control" placeholder="Buscar alumno..." value="<?php if (isset($_GET['search'])) echo $_GET['search']; ?>">
          <button class="btn btn-success" type="submit">Buscar</button>
        </div>
      </form>

      <!-- Mensaje de búsqueda -->
      <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
        <div class="alert alert-info shadow-sm">
          Mostrando resultados para: <strong><?= htmlspecialchars($_GET['search']) ?></strong>
        </div>
      <?php endif; ?>

      <!-- Tabla de resultados -->
      <div class="table-responsive shadow-sm">
        <table class="table table-bordered border-info table-hover align-middle">
          <thead class="thead-navy text-center">
            <tr>
              <th>Nombre</th>
              <th>Número de Matrícula</th>
              <th>Semestre y Grupo</th>
              <th>Especialidad</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            if (isset($_GET['search']) && !empty($_GET['search'])) {
              $search = mysqli_real_escape_string($conn, $_GET['search']);
              $query = "SELECT * FROM banda_reglamentaria WHERE Nombre LIKE '%$search%' 
              OR Matricula LIKE '%$search%'
              OR Semestre_y_Grupo LIKE '%$search%' 
              OR Especialidad LIKE '%$search%'";
            } else {
              $query = "SELECT * FROM banda_reglamentaria";
            }

            $result_tasks = mysqli_query($conn, $query);

            while ($row = mysqli_fetch_array($result_tasks)) { ?>
              <tr>
                <td><?= $row['Nombre'] ?></td>
                <td><?= isset($row['Matricula']) ? $row['Matricula'] : '' ?></td>
                <td><?= $row['Semestre_y_Grupo'] ?></td>
                <td><?= $row['Especialidad'] ?></td>
                <td>
                  <div class="d-flex justify-content-center gap-1">
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-outline-secondary btn-sm" title="Editar">
                      <i class="fa-solid fa-pen"></i>
                    </a>
                    <a href="delete_task.php?id=<?= $row['id'] ?>" class="btn btn-outline-dark btn-sm" title="Eliminar">
                      <i class="fa-solid fa-square-xmark"></i>
                    </a>
                    <?php
                      // Sumar las asistencias de clase_1 a clase_15 para este alumno y club
                      $asist = mysqli_query($conn, "SELECT 
                        COALESCE(clase_1,0)+COALESCE(clase_2,0)+COALESCE(clase_3,0)+COALESCE(clase_4,0)+COALESCE(clase_5,0)+
                        COALESCE(clase_6,0)+COALESCE(clase_7,0)+COALESCE(clase_8,0)+COALESCE(clase_9,0)+COALESCE(clase_10,0)+
                        COALESCE(clase_11,0)+COALESCE(clase_12,0)+COALESCE(clase_13,0)+COALESCE(clase_14,0)+COALESCE(clase_15,0) AS total
                        FROM asistencias_banda_reglamentaria WHERE alumno_id={$row['id']} AND club='$club' LIMIT 1");
                      $asist_row = mysqli_fetch_assoc($asist);
                      $total_asist = $asist_row ? intval($asist_row['total']) : 0;
                      $boleta_activa = ($total_asist >= 15);
                    ?>
                    <a href="ver_boleta.php?club=<?= $club ?>&id=<?= $row['id'] ?>"
                       class="btn btn-outline-info btn-sm<?= $boleta_activa ? '' : ' disabled' ?>"
                       title="Boleta"
                       <?= $boleta_activa ? '' : 'tabindex="-1" aria-disabled="true"' ?>>
                      <i class="fa-solid fa-file-lines"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php 
            } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include("incluves/footer.php"); ?>
