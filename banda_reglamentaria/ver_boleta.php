<?php
include("../conexion.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['club'])) {
    echo "Datos no válidos.";
    exit();
}

$id = (int)$_GET['id'];
$club = $_GET['club'];

$clubs_validos = ['ajedrez', 'artesanias', 'atletismo', 'banda_reglamentaria', 'banda_monumental', 'banderolas', 'basquetbol_femenil', 'basquetbol_varonil', 'bastoneras', 'box', 'danza', 'dancelatino', 'dibujo', 'futbol_femenil', 'futbol_varonil', 'idiomas', 'mariachi', 'manualidades', 'panderos', 'robotica', 'rondalla', 'suertes_charras', 'taekwondo', 'volibol_femenil', 'volibol_varonil' ];
if (!in_array($club, $clubs_validos)) {
    die("Club inválido.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $boleta_contenido = $_POST['boleta_contenido'] ?? '';

$query = "INSERT INTO boletas (alumno_id, club, contenido) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "iss", $id, $club, $boleta_contenido);


    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Boleta enviada correctamente'); window.location='index.php';</script>";;
        exit();
    } else {
        $error = "Error al enviar la boleta: " . mysqli_error($conn);
    }
}


// Consultar datos del alumno y boleta guardada
$query = "SELECT * FROM banda_reglamentaria WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "Alumno no encontrado.";
    exit();
}

// Preparar contenido de la boleta para el textarea
ob_start();
?>

<div class="titulo"><?= ucfirst($club) ?></div>
<h1>Centro de Bachillerato Tecnológico Agropecuario No. 162</h1>

<div class="boleta-body">
  <div class="boleta-info">
    <div class="campo">Nombre: <span class="valor"><?= htmlspecialchars($row['Nombre']) ?></span></div>
    <div class="campo">Especialidad: <span class="valor"><?= htmlspecialchars($row['Especialidad']) ?></span></div>
    <div class="campo">Semestre y Grupo: <span class="valor"><?= htmlspecialchars($row['Semestre_y_Grupo']) ?></span></div>
  </div>

  <div class="qr-box">
    <img src="https://api.qrserver.com/v1/create-qr-code/?data=<?= urlencode("http://192.168.1.170/GESTION_ESCOLAR/perfil.php?club=$club&id=".$row['id']) ?>&size=120x120" alt="QR de verificación">
  </div>
</div>

<div class="nota">
  El alumno ha participado activamente en las actividades del grupo y muestra compromiso con su formación integral.
</div>

<div class="firmas">
<div class="firma-izquierda">
  <p>Jefe del departamento Paraescolares</p>
</div>
<div class="firma-centro">
  <p>Departamento de Vinculación</p>
</div>
<div class="firma-derecha">
  <p>Instructor / Maestro del Paraescolar</p>
</div>
</div>

<?php
$boleta_html = ob_get_clean();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <link rel="icon" href="../images/logo.png" type="image/png">
  <title>Boleta del Alumno</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", Arial, sans-serif;
      background: linear-gradient(135deg, #0d1b2a, #1b263b, #1d3557);
      background-attachment: fixed;
      color: #222;
    }
.contenedor {
  max-width: 900px;
  margin: 60px auto;
  background-image: url('../images/logo.png'); /* imagen de fondo */
  background-size: cover; /* hace que la imagen cubra todo el contenedor */
  background-position: center;
  background-repeat: no-repeat;
  padding: 40px;
  border-radius: 18px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.53);
  position: relative;
  overflow: hidden;
}

/* capa blanca semitransparente para mantener legible el texto */
.contenedor::before {
  content: "";
  position: absolute;
  inset: 0;
  background-color: rgba(255, 255, 255, 0.81); /* ajusta la opacidad a tu gusto */
  border-radius: 18px;
  z-index: 0;
}

/* asegura que el contenido quede por encima del fondo */
.contenedor > * {
  position: relative;
  z-index: 1;
}

    .titulo {
      text-align: center;
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 10px;
      color: #007f5f; /* Verde principal */
    }
    h1 {
      text-align: center;
      font-size: 18px;
      margin-bottom: 25px;
      color: #0d1b2a; /* Azul marino */
    }
    .boleta-body {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 30px;
      flex-wrap: wrap;
    }
    .boleta-info {
      flex: 2;
      background: #f1fdf7b0;
      padding: 20px;
      border-radius: 12px;
      border-left: 6px solid #f3f3f3ff;
    }
    .qr-box {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background: #ffffffab;
      padding: 15px;
      border-radius: 12px;
    }
    .qr-box img {
      max-width: 120px;
    }
    .campo {
      font-size: 18px;
      margin: 12px 0;
      font-weight: bold;
      color: #0d1b2a;
    }
    .valor {
      font-weight: normal;
      color: #333;
    }
    .nota {
      margin-top: 35px;
      font-size: 17px;
      line-height: 1.5;
      text-align: justify;
      color: #1b263b;
      padding: 15px;
      background: #f8fafc;
      border-left: 6px solid #007f5f;
      border-radius: 10px;
    }
    .firmas {
      display: flex;
      justify-content: space-between;
      margin-top: 80px;
      font-weight: bold;
      color: #0d1b2a;
    }
    .firma-izquierda, .firma-centro, .firma-derecha {
      width: 25%;
      text-align: center;
      padding: 5px;
      border-top: 2px solid #007f5f;
    }

    /* Botón enviar */
    .enviar-btn {
      display: flex;
      justify-content: center;
      margin-top: 40px;
    }
    .enviar-btn button {
      background: #007f5f;
      color: white;
      border: none;
      padding: 12px 28px;
      font-size: 16px;
      border-radius: 10px;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.2s ease;
    }
    .enviar-btn button:hover {
      background: #006845;
      transform: scale(1.05);
    }
  </style>
</head>
<body>
  <div class="contenedor">
    <form action="" method="POST">
      <?= $boleta_html ?>

      <!-- Boleta en textarea oculta -->
      <textarea name="boleta_contenido" style="display:none;"><?= htmlspecialchars($boleta_html) ?></textarea>

      <!-- Botón enviar dentro del formulario -->
      <div class="enviar-btn">
        <button type="submit">Enviar</button>
      </div>
    </form>
  </div>
</body>

</html>
