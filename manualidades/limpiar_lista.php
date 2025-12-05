<?php
include("../conexion.php");
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$club = 'manualidades';

// Elimina todos los alumnos
mysqli_query($conn, "DELETE FROM manualidades");

// Elimina todas las asistencias del club
mysqli_query($conn, "DELETE FROM asistencias_manualidades WHERE club='$club'");

$_SESSION['message'] = 'Lista y asistencias eliminadas correctamente.';
$_SESSION['message_type'] = 'success';
header("Location: index.php");
exit;