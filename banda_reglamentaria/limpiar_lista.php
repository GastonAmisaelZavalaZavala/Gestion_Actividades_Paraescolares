<?php
include("../conexion.php");
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$club = 'banda_reglamentaria';

// Elimina todos los alumnos
mysqli_query($conn, "DELETE FROM banda_reglamentaria");

// Elimina todas las asistencias del club
mysqli_query($conn, "DELETE FROM asistencias_banda_reglamentaria WHERE club='$club'");

$_SESSION['message'] = 'Lista y asistencias eliminadas correctamente.';
$_SESSION['message_type'] = 'success';
header("Location: index.php");
exit;