<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost"; //nombre del host
$user = "root"; //nombre del usuario
$password = ""; //contraseña de la base de datos
$database = "gestion_escolar";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
