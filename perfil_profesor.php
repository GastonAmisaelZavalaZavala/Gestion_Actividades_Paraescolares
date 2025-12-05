<?php
session_start();
include("conexion.php");

// Validar sesión
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'maestro') {
    header("Location: /GESTION_ESCOLAR/index.php");
    exit();
}

// Prioridad: id_maestro en GET, sino tomar el de la sesión
$id_maestro = isset($_GET['id_maestro']) ? (int)$_GET['id_maestro'] : $_SESSION['id_maestro'];

// Obtener datos del maestro
$result = mysqli_query($conn, "SELECT nombre FROM maestros WHERE id_maestro = '$id_maestro'");
if (!$row = mysqli_fetch_assoc($result)) {
    echo "Maestro no encontrado";
    exit();
}
$nombre_maestro = $row['nombre'];

$club_icons = [
    'ajedrez' => 'fa-chess',
    'artesanias' => 'fa-paint-brush',
    'atletismo' => 'fa-running',
    'banda_reglamentaria' => 'fa-drum',
    'banda_monumental' => 'fa-drum',
    'banderolas' => 'fa-flag',
    'basquetbol_femenil' => 'fa-basketball-ball',
    'basquetbol_varonil' => 'fa-basketball-ball',
    'bastoneras' => 'fa-star',
    'boxeo' => 'fa-fist-raised',
    'danza' => 'fa-shoe-prints',
    'danzal' => 'fa-shoe-prints',
    'dibujo' => 'fa-pencil-alt',
    'futbol_femenil' => 'fa-futbol',
    'futbol_varonil' => 'fa-futbol',
    'idiomas' => 'fa-language',
    'mariachi' => 'fa-guitar',
    'manualidades' => 'fa-scissors',
    'panderos' => 'fa-drum',
    'robotica' => 'fa-robot',
    'rondalla' => 'fa-guitar',
    'suertes_charras' => 'fa-hat-cowboy',
    'taekwondo' => 'fa-user-ninja',
    'volibol_femenil' => 'fa-volleyball-ball',
    'volibol_varonil' => 'fa-volleyball-ball'
];

$nombres_visibles = [
    'ajedrez' => 'Ajedrez',
    'artesanias' => 'Artesanías',
    'atletismo' => 'Atletismo',
    'banda_reglamentaria' => 'Banda Reglamentaria',
    'banda_monumental' => 'Banda Monumental',
    'banderolas' => 'Banderolas',
    'basquetbol_femenil' => 'Baloncesto Femenil',
    'basquetbol_varonil' => 'Baloncesto Varonil',
    'bastoneras' => 'Bastoneras',
    'boxeo' => 'Box',
    'danza' => 'Danza',
    'dancelatino' => 'Dance Latino',
    'dibujo' => 'Dibujo',
    'futbol_femenil' => 'Fútbol Femenil',
    'futbol_varonil' => 'Fútbol Varonil',
    'idiomas' => 'Idiomas',
    'mariachi' => 'Mariachi',
    'manualidades' => 'Manualidades',
    'panderos' => 'Panderos',
    'robotica' => 'Robótica',
    'rondalla' => 'Rondalla',
    'suertes_charras' => 'Suertes Charras',
    'taekwondo' => 'Taekwondo',
    'volibol_femenil' => 'Voleibol Femenil',
    'volibol_varonil' => 'Voleibol Varonil'
];

// --- Obtener clubes actuales del maestro ---
$clubes_previos = [];
$res_clubes = mysqli_query($conn, "SELECT club FROM maestro_clubes WHERE id_maestro='$id_maestro'");
while ($row = mysqli_fetch_assoc($res_clubes)) {
    $clubes_previos[] = $row['club'];
}

// --- Agregar nuevos clubes ---
if (isset($_GET['club'])) {
    $clubes_nuevos = (array)$_GET['club'];
    foreach ($clubes_nuevos as $club_nuevo) {
        if (!in_array($club_nuevo, $clubes_previos)) {
            mysqli_query($conn, "INSERT INTO maestro_clubes (id_maestro, club) 
                                 VALUES ('$id_maestro', '" . mysqli_real_escape_string($conn, $club_nuevo) . "')");
            $clubes_previos[] = $club_nuevo;
        }
    }
}

// --- Eliminar club ---
if (isset($_GET['eliminar_club'])) {
    $club_eliminar = $_GET['eliminar_club'];
    mysqli_query($conn, "DELETE FROM maestro_clubes 
                         WHERE id_maestro='$id_maestro' 
                         AND club='" . mysqli_real_escape_string($conn, $club_eliminar) . "'");
    $clubes_previos = array_diff($clubes_previos, [$club_eliminar]);
}

// --- Eliminar perfil completo ---
if (isset($_GET['eliminar_perfil']) && $_GET['eliminar_perfil'] == '1') {
    mysqli_query($conn, "DELETE FROM maestros WHERE id_maestro='$id_maestro'");
    mysqli_query($conn, "DELETE FROM maestro_clubes WHERE id_maestro='$id_maestro'");
    session_unset();
    session_destroy();
    header("Location: index.php?perfil_eliminado=1");
    exit();
}

$clubes = $clubes_previos;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../images/icono.ico" type="image/png">
<title>Perfil del Maestro</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
    body {
      background: linear-gradient(135deg, #232526 0%, #414345 100%);
      font-family: 'Segoe UI', Arial, sans-serif;
      color: #fff;
      margin: 0;
      padding: 0;
      min-height: 100vh;
    }
    .card {
      max-width: 600px;
      background: #001f3f;
      margin: 60px auto 0 auto;
      padding: 40px 30px 30px 30px;
      border-radius: 22px;
      color: #fff;
      box-shadow: 0 8px 30px rgba(0,0,0,0.5);
      position: relative;
      overflow: hidden;
    }
        .card:before {
      content: "";
      position: absolute;
      top: -60px;
      right: -60px;
      width: 180px;
      height: 180px;
      background: rgba(255,255,255,0.04);
      border-radius: 50%;
      z-index: 0;
    }
    h2 {
      color: #ffdada;
      font-weight: bold;
      margin-bottom: 18px;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-size: 2rem;
      position: relative;
      z-index: 1;
    }
    .profile-icon {
      font-size: 2.5rem;
      color: #ffdada;
      margin-bottom: 10px;
      display: block;
      text-align: center;
    }
    .profile-info {
      margin-bottom: 25px;
      position: relative;
      z-index: 1;
    }
    .profile-info strong {
      color: #ffdada;
      font-size: 1.1rem;
    }
    .add-section {
      margin-bottom: 25px;
      position: relative;
      z-index: 1;
    }
    .add-section label {
      font-weight: bold;
      color: #ffdada;
    }
    select {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: none;
      margin-top: 10px;
      font-size: 16px;
      background: #f8f9fa;
      color: #222;
    }
    .add-btn {
      margin-top: 18px;
      padding: 10px 22px;
      border: none;
      border-radius: 8px;
      background-color: #7b8d39ff;
      color: white;
      cursor: pointer;
      font-size: 16px;
      transition: background 0.2s;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .add-btn i {
      margin-right: 6px;
    }
    .add-btn:hover {
      background-color: #688a41ff;
    }
    .club-list {
      margin-top: 18px;
      position: relative;
      z-index: 1;
    }
    .club-card {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 12px;
      padding: 13px 18px;
      border-radius: 12px;
      background: linear-gradient(90deg, #1fb438ff 80%, #80e247ff 100%);
      font-size: 18px;
      font-weight: bold;
      box-shadow: 0 2px 8px rgba(0,0,0,0.10);
      position: relative;
      transition: transform 0.1s;
    }
    .club-card:hover {
      transform: translateY(-2px) scale(1.01);
      box-shadow: 0 4px 16px rgba(0,0,0,0.13);
    }
    .club-card a {
      color: white;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .club-card a:hover {
      text-decoration: underline;
    }
    .delete-btn {
      background: none;
      border: none;
      color: #ffdada;
      font-size: 22px;
      cursor: pointer;
      margin-left: 10px;
      transition: color 0.2s;
      padding: 0 6px;
    }
    .delete-btn:hover {
      color: #ff4d4d;
      background: none;
    }
    .footer-links {
      margin-top: 35px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
      z-index: 1;
    }
    .footer-links a {
      color: #ffdada;
      text-decoration: none;
      font-size: 1rem;
      transition: color 0.2s;
      margin-right: 18px;
    }
    .footer-links a:last-child {
      margin-right: 0;
    }
    .footer-links a:hover {
      color: #fff;
      text-decoration: underline;
    }
    @media (max-width: 700px) {
      .card { padding: 25px 8px 18px 8px; }
      .club-card { font-size: 16px; padding: 10px 10px; }
      h2 { font-size: 1.3rem; }
    }
    #orientation-warning {
      display: none;
      position: fixed;
      top:0; left:0; right:0; bottom:0;
      background: rgba(0,0,0,0.9);
      color: white;
      font-size: 22px;
      text-align: center;
      padding-top: 40%;
      z-index: 9999;
    }
</style>
</head>
<body>
<!-- Overlay aviso orientación -->
<div id="orientation-warning">
  <i class="fa-solid fa-mobile-screen fa-2x"></i><br><br>
  Por favor gira tu dispositivo a <b>horizontal</b>.
</div>

<div class="card">
  <span class="profile-icon"><i class="fa-solid fa-chalkboard-user"></i></span>
  <h2>Perfil del Maestro</h2>
  <div class="profile-info">
    <p><strong><i class="fa-solid fa-user"></i> Nombre:</strong> <?= htmlspecialchars($nombre_maestro) ?></p>
  </div>

  <div class="add-section">
    <form action="perfil_profesor.php" method="get">
      <label for="club"><i class="fa-solid fa-plus"></i> Agregar Paraescolar:</label>
      <select name="club[]" id="club" multiple size="6">
        <?php foreach ($nombres_visibles as $clave => $valor): ?>
          <?php if (!in_array($clave, $clubes)): ?>
            <option value="<?= $clave ?>"><?= $valor ?></option>
          <?php endif; ?>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="add-btn"><i class="fa-solid fa-plus"></i>Agregar</button>
    </form>
  </div>

  <div class="club-list">
    <?php foreach ($clubes as $club): ?>
      <?php if (isset($nombres_visibles[$club])): ?>
        <div class="club-card">
          <a href="<?= $club ?>/index.php">
            <i class="fa-solid <?= $club_icons[$club] ?? 'fa-star' ?>"></i>
            <?= htmlspecialchars($nombres_visibles[$club]) ?>
          </a>
          <form action="perfil_profesor.php" method="get" style="display:inline;">
            <button type="submit" name="eliminar_club" value="<?= $club ?>" class="delete-btn" title="Eliminar">
              <i class="fa fa-times"></i>
            </button>
          </form>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>

  <div class="footer-links">
    <a href="index.php?id_maestro=<?= $id_maestro ?>"><i class="fa-solid fa-arrow-left"></i> Volver al registro</a>
    </a>
  </div>
</div>

<script>
function checkOrientation() {
  if (window.innerHeight > window.innerWidth) {
    document.getElementById("orientation-warning").style.display = "block";
  } else {
    document.getElementById("orientation-warning").style.display = "none";
  }
}
window.addEventListener("resize", checkOrientation);
window.addEventListener("load", checkOrientation);
</script>
</body>
</html>
