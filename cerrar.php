<?php
include("conexion.php");

if (!isset($_GET['club'], $_GET['id'])) {
    die("Parámetros incompletos.");
}

$club = $_GET['club'];
$id = (int)$_GET['id'];

$clubs_validos = ['ajedrez', 'artesanias', 'atletismo', 'banda_reglamentaria', 'banda_monumental', 'banderolas', 'basquetbol_femenil', 'basquetbol_varonil', 'bastoneras', 'boxeo', 'danza', 'danzal', 'dibujo', 'futbol_femenil', 'futbol_varonil', 'idiomas', 'mariachi', 'manualidades', 'panderos', 'robotica', 'rondalla', 'suertes_charras', 'taekwondo', 'volibol_femenil', 'volibol_varonil' ];
if (!in_array($club, $clubs_validos)) {
    die("Club inválido.");
}

$tabla = ($club === 'rondalla') ? 'task' : $club;

$query = "DELETE FROM $tabla WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Alumno eliminado correctamente.'); window.location='index.php';</script>";
} else {
    echo "Error al eliminar el registro: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
