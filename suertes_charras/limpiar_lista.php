<?php
include("../conexion.php");
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$club = 'suertes_charras';

// Elimina todos los alumnos
mysqli_query($conn, "DELETE FROM suertes_charras");

// Elimina todas las asistencias del club
mysqli_query($conn, "DELETE FROM asistencias_suertes_charras WHERE club='$club'");

$_SESSION['message'] = 'Lista y asistencias eliminadas correctamente.';
$_SESSION['message_type'] = 'success';
header("Location: index.php");
exit;