<?php
include("../conexion.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}  // <-- Faltaba esta llave

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Elimina las asistencias del alumno
    mysqli_query($conn, "DELETE FROM asistencias_banda_reglamentaria WHERE alumno_id = $id");

    // Elimina el alumno de la tabla task
    $query = "DELETE FROM banda_reglamentaria WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query Failed");
    } else {
        $_SESSION['message'] = 'Registro eliminado con éxito';
        $_SESSION['message_type'] = 'danger';
        header("Location: index.php");
        exit;
    }
} else {
    $_SESSION['message'] = 'ID de registro no válido';
    $_SESSION['message_type'] = 'warning';
    header("Location: index.php");
    exit;
}
?>