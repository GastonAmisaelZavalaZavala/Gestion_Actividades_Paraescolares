<?php
require __DIR__ . '/../pdf/vendor/autoload.php';
include("../conexion.php");

use Dompdf\Dompdf;
use Dompdf\Options;

// Configuración de Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// Consulta para traer todas las boletas guardadas
$query = "SELECT * FROM boletas ORDER BY id ASC";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    die("No hay boletas registradas.");
}

// Contenido del PDF
$html = '<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
body {
    font-family: Arial, sans-serif;
    margin: 40px;
    background-image: url("../images/logo.png");
    background-size: 400px auto;
    background-repeat: no-repeat;
    background-position: center 60%;
}
.boleta { page-break-after: always; background-color: rgba(255,255,255,0.65); padding: 40px; border-radius: 15px; }
.titulo { text-align: center; font-size: 25px; font-weight: bold; margin-bottom: 10px; color: #800000; }
h1 { text-align: center; font-size: 17px; margin-bottom: 20px; color: #5a0000; }
.boleta-body { display: flex; justify-content: space-between; align-items: flex-start; gap: 30px; flex-wrap: wrap; }
.boleta-info { flex: 2; }
.qr-box { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; }
.qr-box img { max-width: 120px; }
.campo { font-size: 18px; margin: 15px 0; font-weight: bold; color: #222; }
.valor { font-weight: normal; }
.nota { margin-top: 30px; font-size: 18px; text-align: justify; }
.firmas { display: flex; justify-content: space-between; margin-top: 60px; font-weight: bold; color: #5a0000; }
.firma-izquierda, .firma-derecha { width: 45%; text-align: center; }
</style>
</head>
<body>';

// Generar cada boleta en una página
while ($row = mysqli_fetch_assoc($result)) {
    $html .= '<div class="boleta">' . $row['contenido'] . '</div>';
}

$html .= '</body></html>';

// Generar el PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Descargar PDF
$dompdf->stream("boletas.pdf", ["Attachment" => true]);
exit;
