<?php
session_start();
include("conexion.php");

// Validar sesión
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$nombre_admin = $_SESSION['nombre'] ?? 'Administrador';
$id_admin = $_SESSION['id_admin'] ?? 0;

$mensaje = "";
$mensaje_tipo = "";

// Registrar nuevo maestro
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['registrar_maestro'])) {
    $nombre_maestro = trim($_POST['nombre_maestro']);
    
    if (!empty($nombre_maestro)) {
        // Verificar si ya existe
        $check = mysqli_prepare($conn, "SELECT id_maestro FROM maestros WHERE nombre = ?");
        mysqli_stmt_bind_param($check, "s", $nombre_maestro);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);
        
        if (mysqli_stmt_num_rows($check) == 0) {
            mysqli_stmt_close($check);
            $query = "INSERT INTO maestros (nombre) VALUES (?)";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "s", $nombre_maestro);
            
            if (mysqli_stmt_execute($stmt)) {
                $mensaje = "Maestro registrado exitosamente";
                $mensaje_tipo = "success";
            } else {
                $mensaje = "Error al registrar el maestro";
                $mensaje_tipo = "danger";
            }
            mysqli_stmt_close($stmt);
        } else {
            $mensaje = "Este maestro ya está registrado";
            $mensaje_tipo = "warning";
            mysqli_stmt_close($check);
        }
    } else {
        $mensaje = "Por favor ingresa un nombre";
        $mensaje_tipo = "warning";
    }
}

// Eliminar maestro
if (isset($_GET['eliminar_maestro'])) {
    $id_maestro = intval($_GET['eliminar_maestro']);
    
    // Primero eliminar sus clubes asociados
    mysqli_query($conn, "DELETE FROM maestro_clubes WHERE id_maestro='$id_maestro'");
    
    // Luego eliminar al maestro
    if (mysqli_query($conn, "DELETE FROM maestros WHERE id_maestro='$id_maestro'")) {
        $mensaje = "Maestro eliminado correctamente";
        $mensaje_tipo = "success";
    } else {
        $mensaje = "Error al eliminar el maestro";
        $mensaje_tipo = "danger";
    }
}

// Limpiar todos los datos de la BD
if (isset($_GET['limpiar_datos']) && $_GET['limpiar_datos'] == '1') {
    // Desactivar verificación de claves foráneas temporalmente
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
    
    // Lista de tablas a limpiar (excepto administrador para mantener la sesión actual)
    $tablas = [
        'maestro_clubes',  // Primero las tablas dependientes
        'maestros',
        'asistencias_ajedrez',
        'asistencias_artesanias',
        'asistencias_atletismo',
        'asistencias_banda_reglamentaria',
        'asistencias_banda_monumental',
        'asistencias_banderolas',
        'asistencias_basquetbol_femenil',
        'asistencias_basquetbol_varonil',
        'asistencias_bastoneras',
        'asistencias_boxeo',
        'asistencias_dancelatino',
        'asistencias_danza',
        'asistencias_dibujo',
        'asistencias_futbol_femenil',
        'asistencias_futbol_varonil',
        'asistencias_idiomas',
        'asistencias_mariachi',
        'asistencias_manualidades',
        'asistencias_panderos',
        'asistencias_robotica',
        'asistencias_rondalla',
        'asistencias_suertes_charras',
        'asistencias_taekwondo',
        'asistencias_volibol_femenil',
        'asistencias_volibol_varonil',
        'boletas',
        'ajedrez',
        'artesanias',
        'atletismo',
        'banda_reglamentaria',
        'banda_monumental',
        'banderolas',
        'basquetbol_femenil',
        'basquetbol_varonil',
        'bastoneras',
        'boxeo',
        'dancelatino',
        'danza',
        'dibujo',
        'futbol_femenil',
        'futbol_varonil',
        'idiomas',
        'mariachi',
        'manualidades',
        'panderos',
        'robotica',
        'rondalla',
        'task',
        'suertes_charras',
        'taekwondo',
        'volibol_femenil',
        'volibol_varonil'
        // Agrega aquí más tablas si las tienes
    ];
    
    $tablas_limpiadas = 0;
    $tablas_no_existen = [];
    $errores = [];
    
    foreach ($tablas as $tabla) {
        // Verificar si la tabla existe
        $check_table = mysqli_query($conn, "SHOW TABLES LIKE '$tabla'");
        
        if (mysqli_num_rows($check_table) == 0) {
            // La tabla no existe, saltarla
            $tablas_no_existen[] = $tabla;
            continue;
        }
        
        // Intentar TRUNCATE
        $resultado = @mysqli_query($conn, "TRUNCATE TABLE `$tabla`");
        if ($resultado) {
            $tablas_limpiadas++;
        } else {
            // Si TRUNCATE falla, intentar con DELETE
            $resultado_delete = @mysqli_query($conn, "DELETE FROM `$tabla`");
            if ($resultado_delete) {
                $tablas_limpiadas++;
            } else {
                $errores[] = $tabla;
            }
        }
    }
    
    // Reactivar verificación de claves foráneas
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
    
    if (count($errores) > 0) {
        $mensaje = "Se limpiaron $tablas_limpiadas tablas. Errores en: " . implode(', ', $errores);
        $mensaje_tipo = "warning";
    } else {
        $mensaje = "Se limpiaron exitosamente $tablas_limpiadas tablas de la base de datos";
        if (count($tablas_no_existen) > 0) {
            $mensaje .= " (Se omitieron " . count($tablas_no_existen) . " tablas que no existen)";
        }
        $mensaje_tipo = "success";
    }
}

// Eliminar cuenta admin
if (isset($_GET['eliminar_cuenta']) && $_GET['eliminar_cuenta'] == '1') {
    mysqli_query($conn, "DELETE FROM administrador WHERE id_admin='$id_admin'");
    session_unset();
    session_destroy();
    header("Location: index.php?cuenta_eliminada=1");
    exit();
}

// Obtener todos los maestros
$maestros_query = mysqli_query($conn, "SELECT * FROM maestros ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../images/icono.ico" type="image/png">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perfil del Administrador</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
body {
  background: linear-gradient(135deg, #232526 0%, #414345 100%);
  font-family: 'Segoe UI', Arial, sans-serif;
  color: #fff;
  margin: 0;
  padding: 20px 0;
  min-height: 100vh;
}

.main-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 0 20px;
}

.card {
  background: #001f3f;
  margin: 20px auto;
  padding: 30px;
  border-radius: 20px;
  color: #fff;
  box-shadow: 0 8px 30px rgba(0,0,0,0.5);
}

h2 {
  color: #ffdada;
  font-weight: bold;
  margin-bottom: 20px;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-size: 1.8rem;
  text-align: center;
}

h3 {
  color: #ffdada;
  font-size: 1.3rem;
  margin-bottom: 15px;
  border-bottom: 2px solid #ffdada;
  padding-bottom: 10px;
}

.profile-icon {
  font-size: 2.5rem;
  color: #ffdada;
  margin-bottom: 15px;
  display: block;
  text-align: center;
}

.profile-info {
  margin-bottom: 25px;
  text-align: center;
  background: rgba(255,255,255,0.05);
  padding: 20px;
  border-radius: 15px;
}

.profile-info strong {
  color: #ffdada;
  font-size: 1.1rem;
  display: block;
  margin-bottom: 8px;
}

.profile-info p {
  font-size: 1.3rem;
  margin: 0;
}

.buttons-container {
  display: flex;
  gap: 15px;
  margin-bottom: 30px;
  flex-wrap: wrap;
}

.btn-custom {
  padding: 12px 25px;
  border: none;
  border-radius: 12px;
  font-size: 15px;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  flex: 1;
  justify-content: center;
  min-width: 150px;
}

.btn-primary-custom {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.btn-secondary-custom {
  background: linear-gradient(135deg, #7b8d39ff 0%, #688a41ff 100%);
  color: white;
}

.btn-danger-custom {
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  color: white;
}

.btn-warning-custom {
  background: linear-gradient(135deg, #ff9a56 0%, #ff6a00 100%);
  color: white;
}

.btn-custom:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}

.content-section {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 20px;
  margin-top: 30px;
}

.table-container {
  background: rgba(255,255,255,0.95);
  padding: 20px;
  border-radius: 15px;
  overflow-x: auto;
}

.table-container h3 {
  color: #001f3f;
  border-color: #001f3f;
}

.register-container {
  background: rgba(255,255,255,0.95);
  padding: 20px;
  border-radius: 15px;
}

.register-container h3 {
  color: #001f3f;
  border-color: #001f3f;
}

.table {
  color: #001f3f;
  margin-bottom: 0;
}

.table thead {
  background: #001f3f;
  color: white;
}

.table tbody tr:hover {
  background: rgba(0, 31, 63, 0.1);
}

.btn-delete {
  background: #dc3545;
  color: white;
  border: none;
  padding: 5px 10px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 14px;
  transition: all 0.3s;
}

.btn-delete:hover {
  background: #c82333;
  transform: scale(1.05);
}

.form-label {
  color: #001f3f;
  font-weight: bold;
  margin-bottom: 8px;
}

.form-control {
  border: 2px solid #001f3f;
  border-radius: 8px;
  padding: 10px;
  font-size: 16px;
}

.form-control:focus {
  border-color: #0f9616;
  box-shadow: 0 0 0 0.2rem rgba(15, 150, 22, 0.25);
}

.btn-register {
  background: #0f9616;
  border: none;
  color: white;
  padding: 12px;
  border-radius: 8px;
  font-weight: bold;
  width: 100%;
  cursor: pointer;
  transition: all 0.3s;
}

.btn-register:hover {
  background: #0c7a12;
  transform: translateY(-2px);
}

@media (max-width: 992px) {
  .content-section {
    grid-template-columns: 1fr;
  }

  .buttons-container {
    flex-direction: column;
  }

  .btn-custom {
    width: 100%;
  }
}

@media (max-width: 768px) {
  .card {
    padding: 20px 15px;
  }

  h2 {
    font-size: 1.5rem;
  }

  h3 {
    font-size: 1.1rem;
  }

  .profile-icon {
    font-size: 2rem;
  }

  .table-container, .register-container {
    padding: 15px;
  }

  .table {
    font-size: 14px;
  }

  .btn-custom {
    padding: 10px 15px;
    font-size: 14px;
  }
}

@media (max-width: 480px) {
  .main-container {
    padding: 0 10px;
  }

  .card {
    padding: 15px 10px;
  }

  h2 {
    font-size: 1.3rem;
  }

  .table {
    font-size: 12px;
  }

  .btn-delete {
    padding: 4px 8px;
    font-size: 12px;
  }
}
</style>
</head>
<body>
<div class="main-container">
  <div class="card">
    <span class="profile-icon"><i class="fa-solid fa-user-shield"></i></span>
    <h2>Perfil del Administrador</h2>
    
    <div class="profile-info">
      <strong><i class="fa-solid fa-user"></i> Nombre:</strong>
      <p><?= htmlspecialchars($nombre_admin) ?></p>
    </div>

    <div class="buttons-container">
      <a href="inicio.php" class="btn-custom btn-primary-custom">
        <i class="fa-solid fa-home"></i>
        Menú Inicio
      </a>
      
      <a href="index.php" class="btn-custom btn-secondary-custom">
        <i class="fa-solid fa-arrow-left"></i>
        Página de Registro
      </a>
      
      <a href="perfil_admin.php?limpiar_datos=1" 
         class="btn-custom btn-warning-custom" 
         onclick="return confirm('⚠️ ADVERTENCIA: Esto eliminará TODOS los datos de la base de datos (alumnos, asistencias, maestros, clubes, etc). Solo permanecerá tu cuenta de administrador.\n\n¿Estás COMPLETAMENTE seguro de continuar?');">
        <i class="fa-solid fa-trash"></i>
        Limpiar Tablas y Maestros
      </a>
      
      <a href="perfil_admin.php?eliminar_cuenta=1" 
         class="btn-custom btn-danger-custom" 
         onclick="return confirm('¿Estás seguro de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.');">
        <i class="fa-solid fa-user-xmark"></i>
        Eliminar Cuenta
      </a>
    </div>

    <?php if($mensaje): ?>
    <div class="alert alert-<?= $mensaje_tipo ?> alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($mensaje) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="content-section">
      <!-- Tabla de maestros -->
      <div class="table-container">
        <h3><i class="fa-solid fa-chalkboard-user"></i> Maestros Registrados</h3>
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th>Nombre del Maestro</th>
                <th style="width: 100px; text-align: center;">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              if (mysqli_num_rows($maestros_query) > 0):
                while ($maestro = mysqli_fetch_assoc($maestros_query)): 
              ?>
              <tr>
                <td><?= htmlspecialchars($maestro['nombre']) ?></td>
                <td style="text-align: center;">
                  <button 
                    onclick="return confirm('¿Estás seguro de eliminar a este maestro?') && (window.location.href='perfil_admin.php?eliminar_maestro=<?= $maestro['id_maestro'] ?>')"
                    class="btn-delete">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </td>
              </tr>
              <?php 
                endwhile;
              else:
              ?>
              <tr>
                <td colspan="2" style="text-align: center; color: #999;">
                  No hay maestros registrados
                </td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Formulario de registro -->
      <div class="register-container">
        <h3><i class="fa-solid fa-user-plus"></i> Registrar Maestro</h3>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Nombre del Maestro</label>
            <input 
              type="text" 
              name="nombre_maestro" 
              class="form-control" 
              placeholder="Nombre completo del maestro"
              required>
          </div>
          <button type="submit" name="registrar_maestro" class="btn-register">
            <i class="fa-solid fa-plus"></i> Registrar
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>