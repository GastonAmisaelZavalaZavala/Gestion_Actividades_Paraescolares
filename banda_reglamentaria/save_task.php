<?php
include("../conexion.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (
    empty($_POST['Nombre']) ||
    empty($_POST['Matricula']) ||
    empty($_POST['Semestre_y_Grupo']) ||
    empty($_POST['Especialidad']) ||
    $_POST['Especialidad'] === 'select'
) {
    $_SESSION['message'] = 'Por favor, completa todos los campos.';
    $_SESSION['message_type'] = 'success';
    header("Location: index.php");
    exit;
}

if (isset($_POST['save_task'])) {
    $nombre = $_POST['Nombre'];
    $matricula = $_POST['Matricula'];
    $semgrup = $_POST['Semestre_y_Grupo'];
    $especialidad = $_POST['Especialidad'];
    
    $query = "INSERT INTO banda_reglamentaria (Nombre, Matricula, Semestre_y_Grupo, Especialidad) VALUES ('$nombre', '$matricula', '$semgrup', '$especialidad')";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Error al insertar " . mysqli_error($conn));
    } 

    $_SESSION['message'] = 'Tarea guardada con éxito';
    $_SESSION['message_type'] = 'success';


    header("Location: index.php");
    exit();
}
?>
