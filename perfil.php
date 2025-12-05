<?php
include("conexion.php");

if (!isset($_GET['id'], $_GET['club'])) {
    die("Faltan parámetros.");
}

$id = (int)$_GET['id'];
$club = $_GET['club'];
$readonly = isset($_GET['readonly']) && $_GET['readonly'] == '1';

// Nombres visibles
$nombres_visibles = [
    'rondalla' => 'Rondalla',
    'ajedrez' => 'Ajedrez',
    'artesanias' => 'Artesanías',
    'atletismo' => 'Atletismo',
    'banda_reglamentaria' => 'Banda Reglamentaria',
    'banda_monumental' => 'Banda Monumental',
    'banderolas' => 'Banderolas',
    'basquetbol_femenil' => 'Básquetbol Femenil',
    'basquetbol_varonil' => 'Básquetbol Varonil',
    'bastoneras' => 'Bastoneras',
    'boxeo' => 'Box',
    'dancelatino' => 'Dance Latino',
    'danza' => 'Danza',
    'dibujo' => 'Dibujo',
    'futbol_femenil' => 'Fútbol Femenil',
    'futbol_varonil' => 'Fútbol Varonil',
    'idiomas' => 'Idiomas',
    'manualidades' => 'Manualidades',
    'mariachi' => 'Mariachi',
    'panderos' => 'Panderos',
    'robotica' => 'Robótica',
    'suertes_charras' => 'Suertes Charras',
    'taekwondo' => 'Taekwondo',
    'volibol_femenil' => 'Voleibol Femenil',
    'volibol_varonil' => 'Voleibol Varonil',
];
$nombre_club = $nombres_visibles[$club] ?? ucfirst($club);

// Consultar alumno
$tabla = $club;
$query = "SELECT * FROM $tabla WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
if (!$row) die("Alumno no encontrado.");

// Consultar la boleta más reciente
$boleta_query = "SELECT contenido FROM boletas WHERE alumno_id = ? AND club = ? ORDER BY fecha_envio DESC LIMIT 1";
$boleta_stmt = mysqli_prepare($conn, $boleta_query);
mysqli_stmt_bind_param($boleta_stmt, "is", $id, $club);
mysqli_stmt_execute($boleta_stmt);
$boleta_result = mysqli_stmt_get_result($boleta_stmt);
$boleta_data = mysqli_fetch_assoc($boleta_result);

// Preparar boleta si existe
if (!empty($boleta_data['contenido'])) {
    $boleta_html = $boleta_data['contenido'];
} else {
    ob_start();
    ?>
    <div class="aviso-vacio">Este perfil aún no tiene boleta asignada</div>
    <div class="boleta-vacia">
        <div class="icono-vacio"></div>
        <p>Aún no hay nada enviado al perfil del alumno.</p>
    </div>
    <?php
    $boleta_html = ob_get_clean();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../images/icono.ico" type="image/png">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perfil del Estudiante</title>
<style>
* {
  box-sizing: border-box;
}

body {
  background: linear-gradient(135deg, #454546, #666666, #8c8c8c);
  font-family: 'Segoe UI', Arial, sans-serif;
  color: #fff;
  margin: 0;
  padding: 10px;
}

.card {
  max-width: 800px;
  background: #001f3f;
  margin: 20px auto;
  padding: 30px 20px;
  border-radius: 20px;
  color: #fff;
  box-shadow: 0 8px 30px rgba(0,0,0,0.5);
}

h2 { 
  color: #adababff; 
  font-weight: bold; 
  margin-bottom: 20px; 
  text-transform: uppercase; 
  letter-spacing: 1px;
  font-size: 1.5rem;
}

p { 
  margin: 12px 0;
  font-size: 1rem;
  line-height: 1.6;
}

p strong { 
  color: #ffdada; 
  display: inline-block;
  margin-right: 5px;
}

a { 
  color: #ffdada; 
  text-decoration: none;
  padding: 10px 20px;
  background: rgba(255, 218, 218, 0.1);
  border-radius: 8px;
  display: inline-block;
  transition: all 0.3s ease;
}

a:hover { 
  color: #fff;
  background: rgba(255, 218, 218, 0.2);
}

a.disabled { 
  pointer-events: none; 
  opacity: 0.6; 
}

/* Boleta estilo segunda imagen */
.boleta-fondo {
    position: relative;
    background-color: rgba(255,255,255,0.95);
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    color: #000;
}

.titulo { 
  text-align: center; 
  font-size: 1.5rem; 
  font-weight: bold; 
  margin-bottom:5px; 
  color: #007f5f; 
}

h1 { 
  text-align: center; 
  font-size: 1rem; 
  margin-bottom: 20px; 
  color: #0d1b2a; 
}

.boleta-body { 
  display:flex; 
  justify-content: space-between; 
  gap:20px; 
  flex-wrap:wrap; 
}

.boleta-info { 
  flex:2; 
  background:#f1fdf7; 
  padding:20px; 
  border-radius:12px; 
  border-left:6px solid #007f5f;
  min-width: 250px;
}

.qr-box { 
  flex:1; 
  display:flex; 
  justify-content:center; 
  align-items:center; 
  background:#edf2f4; 
  padding:15px; 
  border-radius:12px;
  min-width: 150px;
}

.qr-box img { 
  max-width:120px;
  width: 100%;
  height: auto;
}

.campo { 
  font-size:1rem; 
  margin:10px 0; 
  font-weight:bold; 
  color:#0d1b2a; 
}

.valor { 
  font-weight:normal; 
  color:#333; 
}

.nota { 
  margin-top:25px; 
  font-size:0.95rem; 
  line-height:1.5; 
  text-align:justify; 
  color:#1b263b; 
  padding:12px; 
  background:#f8fafc; 
  border-left:6px solid #007f5f; 
  border-radius:10px; 
}

.firmas { 
  display:flex; 
  justify-content:space-between; 
  margin-top:50px; 
  font-weight:bold; 
  color:#0d1b2a;
  flex-wrap: wrap;
  gap: 15px;
}

.firma-izquierda, .firma-centro, .firma-derecha { 
  flex: 1;
  min-width: 100px;
  text-align:center; 
  padding:5px; 
  border-top:2px solid #007f5f;
  font-size: 0.9rem;
}

.botones-container {
  margin-top:30px; 
  display:flex; 
  justify-content:space-between;
  gap: 15px;
  flex-wrap: wrap;
}

.botones-container a {
  flex: 1;
  min-width: 120px;
  text-align: center;
}

.pdf-container {
  margin-top:40px; 
  text-align:center;
}

.pdf-container button {
  background:#007f5f; 
  color:white; 
  border:none; 
  padding:12px 28px; 
  font-size:1rem; 
  border-radius:10px; 
  cursor:pointer; 
  transition:background 0.3s ease, transform 0.2s ease;
  width: 100%;
  max-width: 300px;
}

.pdf-container button:hover {
  background:#005f45;
  transform: translateY(-2px);
}

.pdf-container button:active {
  transform: translateY(0);
}

/* Media Queries para Tablets */
@media screen and (max-width: 768px) {
  body {
    padding: 5px;
  }

  .card {
    margin: 10px auto;
    padding: 25px 15px;
    border-radius: 15px;
  }

  h2 {
    font-size: 1.3rem;
    margin-bottom: 15px;
  }

  p {
    font-size: 0.95rem;
  }

  .boleta-fondo {
    padding: 15px;
  }

  .titulo {
    font-size: 1.3rem;
  }

  .boleta-body {
    flex-direction: column;
    gap: 15px;
  }

  .boleta-info {
    padding: 15px;
  }

  .qr-box {
    min-width: 100%;
    padding: 20px;
  }

  .firmas {
    gap: 10px;
    margin-top: 30px;
  }

  .firma-izquierda, .firma-centro, .firma-derecha {
    font-size: 0.85rem;
  }
}

/* Media Queries para Móviles */
@media screen and (max-width: 480px) {
  body {
    padding: 0;
  }

  .card {
    margin: 5px auto;
    padding: 20px 12px;
    border-radius: 10px;
  }

  h2 {
    font-size: 1.1rem;
    letter-spacing: 0.5px;
    margin-bottom: 12px;
  }

  p {
    font-size: 0.9rem;
    margin: 10px 0;
  }

  p strong {
    display: block;
    margin-bottom: 3px;
  }

  a {
    padding: 10px 15px;
    font-size: 0.9rem;
  }

  .boleta-fondo {
    padding: 12px;
    border-radius: 10px;
  }

  .titulo {
    font-size: 1.1rem;
    margin-bottom: 8px;
  }

  h1 {
    font-size: 0.9rem;
    margin-bottom: 15px;
  }

  .boleta-info {
    padding: 12px;
    border-left: 4px solid #007f5f;
  }

  .campo {
    font-size: 0.9rem;
    margin: 8px 0;
  }

  .nota {
    font-size: 0.85rem;
    padding: 10px;
    margin-top: 20px;
    border-left: 4px solid #007f5f;
  }

  .firmas {
    flex-direction: column;
    gap: 15px;
    margin-top: 25px;
  }

  .firma-izquierda, .firma-centro, .firma-derecha {
    width: 100%;
    font-size: 0.85rem;
    padding: 8px 5px;
  }

  .botones-container {
    flex-direction: column;
    gap: 10px;
    margin-top: 20px;
  }

  .botones-container a {
    width: 100%;
    text-align: center;
  }

  .pdf-container {
    margin-top: 25px;
  }

  .pdf-container button {
    padding: 12px 20px;
    font-size: 0.95rem;
    width: 100%;
    max-width: 100%;
  }
}

/* Media Query para pantallas muy pequeñas */
@media screen and (max-width: 360px) {
  .card {
    padding: 15px 10px;
  }

  h2 {
    font-size: 1rem;
  }

  p {
    font-size: 0.85rem;
  }

  .boleta-fondo {
    padding: 10px;
  }

  .titulo {
    font-size: 1rem;
  }

  .campo {
    font-size: 0.85rem;
  }

  .nota {
    font-size: 0.8rem;
  }
}
</style>
</head>
<body>

<!-- Pantalla negra inicial -->
<div id="pantallaOrientacion" class="pantalla-orientacion">
  <div class="contenido-orientacion">
    <div class="icono">📱</div>
    <h2>Gira tu dispositivo</h2>
    <p>Para una mejor experiencia, coloca tu teléfono en orientación horizontal.</p>
    <button onclick="continuar()">Continuar</button>
  </div>
</div>

<style>
.pantalla-orientacion {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: black;
  color: white;
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
  flex-direction: column;
  z-index: 9999;
  transition: opacity 0.5s ease;
}

.pantalla-orientacion.oculta {
  opacity: 0;
  pointer-events: none;
}

.contenido-orientacion {
  padding: 20px;
  max-width: 400px;
}

.contenido-orientacion .icono {
  font-size: 60px;
  margin-bottom: 20px;
  animation: girar 2s infinite alternate;
}

@keyframes girar {
  from { transform: rotate(0deg); }
  to { transform: rotate(90deg); }
}

.contenido-orientacion button {
  margin-top: 20px;
  background-color: #00b894;
  color: white;
  border: none;
  padding: 12px 25px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 1rem;
  transition: background 0.3s;
}

.contenido-orientacion button:hover {
  background-color: #01936f;
}
</style>

<script>
function verificarPantalla() {
  const pantalla = document.getElementById('pantallaOrientacion');
  const esMobil = window.innerWidth <= 768;
  const esVertical = window.innerHeight > window.innerWidth;
  const ocultar = sessionStorage.getItem('orientacionVista');

  if (esMobil && esVertical && !ocultar) {
    pantalla.classList.remove('oculta');
  } else {
    pantalla.classList.add('oculta');
  }
}

function continuar() {
  const pantalla = document.getElementById('pantallaOrientacion');
  pantalla.classList.add('oculta');
  sessionStorage.setItem('orientacionVista', 'true');
}

// Detecta cambios de orientación
window.addEventListener('orientationchange', () => {
  setTimeout(verificarPantalla, 200);
});

window.addEventListener('resize', verificarPantalla);
window.addEventListener('load', verificarPantalla);
</script>


<script>
// Detectar si es un dispositivo móvil en modo vertical
function verificarOrientacion() {
  const esMobil = window.innerWidth <= 768;
  const esVertical = window.innerHeight > window.innerWidth;
  const avisoRotar = document.getElementById('avisoRotar');
  
  // Verificar si el usuario ya cerró el aviso en esta sesión
  const avisoCerrado = sessionStorage.getItem('avisoCerrado');
  
  if (esMobil && esVertical && !avisoCerrado) {
    avisoRotar.classList.add('mostrar');
  } else {
    avisoRotar.classList.remove('mostrar');
  }
}

function cerrarAviso() {
  document.getElementById('avisoRotar').classList.remove('mostrar');
  sessionStorage.setItem('avisoCerrado', 'true');
}

// Verificar al cargar la página
window.addEventListener('load', verificarOrientacion);

// Verificar cuando cambie la orientación
window.addEventListener('orientationchange', function() {
  setTimeout(verificarOrientacion, 100);
});

// Verificar cuando cambie el tamaño de la ventana
window.addEventListener('resize', verificarOrientacion);
</script>

<div class="card">
    <h2>INFORMACIÓN DEL ESTUDIANTE</h2>
    <p><strong>Nombre:</strong> <?= htmlspecialchars($row['Nombre']) ?></p>
    <p><strong>Especialidad:</strong> <?= htmlspecialchars($row['Especialidad']) ?></p>
    <p><strong>Semestre y Grupo:</strong> <?= htmlspecialchars($row['Semestre_y_Grupo']) ?></p>
    <p><strong>Paraescolar:</strong> <?= htmlspecialchars($nombre_club) ?></p>

    <div style="margin-top:20px;">
        <div class="boleta-fondo">
            <?php if (!empty($boleta_data['contenido'])): ?>
                <?= $boleta_data['contenido'] ?>
            <?php else: ?>
                <?= $boleta_html ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="botones-container">
        <a href="index.php" class="<?= $readonly ? 'disabled' : '' ?>">Volver a Inicio</a>
    </div>

    <div class="pdf-container">
        <form action="descargar_boleta.php" method="POST" target="_blank">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="club" value="<?= $club ?>">
            <button type="submit">Descargar mi boleta</button>
        </form>
    </div>
</div>

</body>
</html>