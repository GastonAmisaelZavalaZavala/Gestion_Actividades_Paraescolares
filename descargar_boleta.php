<?php
require __DIR__ . '../pdf/vendor/autoload.php'; // Ajusta la ruta si tu carpeta es distinta
include("conexion.php");

use Dompdf\Dompdf;
use Dompdf\Options;

if (!isset($_POST['id'], $_POST['club'])) {
    die("Datos inválidos.");
}

$id = (int)$_POST['id'];
$club = $_POST['club'];

// Buscar boleta
$query = "SELECT contenido FROM boletas WHERE alumno_id = ? AND club = ? ORDER BY fecha_envio DESC LIMIT 1";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "is", $id, $club);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("No se encontró la boleta.");
}

$boleta_html = $row['contenido'];

// Opciones para Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);

// Agregar estilos al contenido
$imgPath = __DIR__ . "/images/logotrans.jpg";
$imgData = base64_encode(file_get_contents($imgPath));
$imgSrc = "data:image/png;base64," . $imgData;

$html = '
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
body { 
    font-family: "Segoe UI", Arial, sans-serif; 
    margin: 0; 
    padding: 20px; 
    background: #f0f0f0;
}
.contenedor {
  max-width: 900px;
  margin: 60px auto;
  background-image: url(' . $imgSrc . ');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  padding: 40px;
  border-radius: 18px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
  position: relative;
  overflow: hidden;
}
.contenedor::before {
  content: "";
  position: absolute;
  inset: 0;
  background-color: rgba(255, 255, 255, 0.81);
  border-radius: 18px;
  z-index: 0;
}
.contenedor > * {
  position: relative;
  z-index: 1;
}

.titulo { 
    text-align: center; 
    font-size: 24px; 
    font-weight: bold; 
    color: #007f5f; 
}
h1 { 
    text-align: center; 
    font-size: 16px; 
    color: #0d1b2a; 
}

/* --- Estructura boleta --- */
.boleta-body { 
    display: table; 
    width: 100%; 
    border-spacing: 20px; 
}
.boleta-info, .qr-box { 
    display: table-cell; 
    vertical-align: top; 
}
.boleta-info { 
    width: 70%; 
    background: #f1fdf7; 
    padding: 20px; 
    border-radius: 12px; 
    border-left: 6px solid #007f5f; 
}
.qr-box { 
    width: 30%; 
    text-align: center; 
    background: #edf2f4; 
    padding: 15px; 
    border-radius: 12px; 
}
.qr-box img { 
    max-width: 120px; 
}

/* --- Campos --- */
.campo { 
    font-size: 16px; 
    margin: 10px 0; 
    font-weight: bold; 
    color: #0d1b2a; 
}
.valor { 
    font-weight: normal; 
    color: #111; 
}

/* --- Nota --- */
.nota { 
    margin-top: 25px; 
    font-size: 15px; 
    line-height: 1.5; 
    text-align: justify; 
    color: #1b263b; 
    padding: 12px; 
    background: #f8fafc; 
    border-left: 6px solid #007f5f; 
    border-radius: 10px; 
}

/* --- Firmas --- */
.firmas { 
    display: table; 
    width: 100%; 
    margin-top: 50px; 
    text-align: center; 
    font-weight: bold; 
    color: #0d1b2a; 
}
.firma-izquierda, .firma-centro, .firma-derecha { 
    display: table-cell; 
    width: 33%; 
    padding: 5px; 
    border-top: 2px solid #007f5f; 
}

/* --- Estilos especiales para impresión/PDF --- */
@media print {
    body { 
        background: #fff; 
        margin: 0; 
        padding: 0; 
    }
    .contenedor { 
        box-shadow: none; 
        border-radius: 0; 
        padding: 20px; 
    }
    .boleta-body { 
        display: table; 
        width: 100%; 
        border-spacing: 10px; 
    }
    .firmas { 
        display: table; 
        width: 100%; 
    }
}
</style>
</head>
<body>
<div class="contenedor">
' . $boleta_html . '
</div>
</body>
</html>
';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Descargar con nombre personalizado
$dompdf->stream("Boleta_Alumno.pdf", ["Attachment" => true]);
