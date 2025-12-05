<?php
include("../conexion.php");
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$club = 'rondalla';

// Elimina todos los alumnos
mysqli_query($conn, "DELETE FROM rondalla");

// Elimina todas las asistencias del club
mysqli_query($conn, "DELETE FROM asistencias_rondalla WHERE club='$club'");

$_SESSION['message'] = 'Lista y asistencias eliminadas correctamente.';
$_SESSION['message_type'] = 'success';
header("Location: index.php");
exit;