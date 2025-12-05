<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" href="../images/iconos/baloncesto.ico" type="image/png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Baloncesto Femenil</title>

  <!-- BOOTSTRAP 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- FONTAWESOME 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- ESTILOS PERSONALIZADOS -->
  <style>
    body {
      background-image: url("../images/fondo.jpg"); /* Ruta relativa a header.php */
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      background-position: center;
    }

    /* Encabezado azul marino */
    thead.thead-marino th {
        background-color: #001f3f !important;
        color: white !important;
        text-align: center;
    }

    .card, .table {
      background-color: rgba(255, 255, 255, 0.85);
      border-radius: 10px;
    }

    /* Azul marino para encabezado de tabla */
    .thead-navy th {
      background-color: #001f3f !important; /* Azul marino */
      color: #fff !important;               /* Letras blancas */
    }

    .btn-navy {
      background-color: #001f3f !important;
      border-color: #001f3f !important;
      color: #fff !important;
    }
    .btn-navy:hover, .btn-navy:focus {
      background-color: #001537 !important;
      border-color: #001537 !important;
      color: #fff !important;
    }    
  </style>
</head>
<body>

  <nav class="navbar navbar-dark bg-success mb-4">
    <div class="container">
      <a href="../inicio.php" class="navbar-brand">INICIO</a>
      <a href="index.php" class="navbar-brand">VOLVER</a>
    </div>
  </nav>
