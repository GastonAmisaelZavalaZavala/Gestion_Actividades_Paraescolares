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
  <title>Baloncesto Varonil</title>

  <!-- BOOTSTRAP 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- FONTAWESOME 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- ESTILOS PERSONALIZADOS -->
  <style>
    body {
      background-image: url("../images/fondo.jpg");
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      background-position: center;
    }

    thead.thead-marino th {
        background-color: #001f3f !important;
        color: white !important;
        text-align: center;
    }

    .card, .table {
      background-color: rgba(255, 255, 255, 0.85);
      border-radius: 10px;
    }

    .thead-navy th {
      background-color: #001f3f !important;
      color: #fff !important;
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

/* ESTILOS RESPONSIVOS PARA MÓVILES */

/* Ajustes generales para móviles */
@media (max-width: 768px) {
  
  /* Reducir padding del container principal */
  .container {
    padding-left: 10px;
    padding-right: 10px;
  }

  /* Ajustar padding vertical */
  .py-5 {
    padding-top: 2rem !important;
    padding-bottom: 2rem !important;
  }

  /* Cards más compactas */
  .card {
    margin-bottom: 1rem;
  }

  .card-body {
    padding: 1rem;
  }

  /* Formularios */
  .form-group {
    margin-bottom: 0.75rem !important;
  }

  .form-control, .form-select {
    font-size: 16px; /* Evita zoom automático en iOS */
  }

  /* Botones más grandes para touch */
  .btn {
    padding: 10px 15px;
    font-size: 14px;
  }

  .btn-sm {
    padding: 8px 12px;
    font-size: 13px;
  }

  /* Botones de acción en grupo */
  .d-flex.gap-2 {
    flex-wrap: wrap;
    gap: 8px !important;
  }

  /* Hacer que los botones ocupen más espacio en móvil */
  .d-flex.justify-content-center.gap-2 a {
    flex: 1 1 calc(50% - 8px);
    min-width: 120px;
    text-align: center;
  }

  /* Tablas responsivas */
  .table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .table {
    font-size: 13px;
    min-width: 600px; /* Fuerza scroll horizontal si es necesario */
  }

  .table th, .table td {
    padding: 8px 6px;
    white-space: nowrap;
  }

  /* Botones de acciones en tabla más pequeños */
  .table .btn-sm {
    padding: 5px 8px;
    font-size: 12px;
  }

  .table .btn-sm i {
    font-size: 14px;
  }

  /* Alertas */
  .alert {
    font-size: 14px;
    padding: 10px;
  }

  /* Navegación */
  .navbar .container {
    padding-left: 10px;
    padding-right: 10px;
  }

  .navbar-brand {
    font-size: 16px;
    padding: 8px 12px;
  }

  /* Buscador */
  .input-group .form-control {
    font-size: 14px;
  }

  .input-group .btn {
    font-size: 14px;
    padding: 8px 15px;
  }

  /* Títulos */
  h3 {
    font-size: 1.5rem;
  }

  h4 {
    font-size: 1.25rem;
  }

  h5 {
    font-size: 1.1rem;
  }

  /* Hacer columnas full width en móvil */
  .col-md-4, .col-md-8 {
    width: 100%;
    max-width: 100%;
  }

  /* Ajustar el card de registro */
  .col-md-4.mb-4 {
    margin-bottom: 1.5rem;
  }

  /* Espaciado entre secciones */
  .row {
    margin-left: -5px;
    margin-right: -5px;
  }

  .row > * {
    padding-left: 5px;
    padding-right: 5px;
  }
}

/* Ajustes para pantallas muy pequeñas (iPhone SE, etc) */
@media (max-width: 375px) {
  
  .btn {
    font-size: 13px;
    padding: 8px 12px;
  }

  .table {
    font-size: 12px;
  }

  .navbar-brand {
    font-size: 14px;
    padding: 6px 10px;
  }

  /* Botones de acción apilados */
  .d-flex.justify-content-center.gap-2 {
    flex-direction: column;
  }

  .d-flex.justify-content-center.gap-2 a {
    width: 100%;
    min-width: auto;
  }

  /* Card de registro más compacto */
  .card-header {
    font-size: 14px;
    padding: 10px;
  }

  .form-group input,
  .form-group select {
    font-size: 15px;
  }
}

/* Ajustes para tabla de asistencias */
@media (max-width: 768px) {
  
  /* Hacer la tabla de asistencias más compacta */
  .table.table-bordered.table-hover thead th {
    font-size: 11px;
    padding: 6px 4px;
  }

  .table.table-bordered.table-hover tbody td {
    font-size: 12px;
    padding: 6px 4px;
  }

  /* Checkboxes más grandes para touch */
  input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
  }

  /* Botón de guardar asistencias */
  .btn.btn-navy {
    width: 100%;
    margin-top: 15px;
  }
}

/* Ajustes para el formulario de edición */
@media (max-width: 768px) {
  
  .col-md-4.mx-auto {
    width: 100%;
    max-width: 100%;
  }

  .container.p-4 {
    padding: 1rem !important;
  }
}

/* Ajustes para importar/exportar */
@media (max-width: 768px) {
  
  .card.shadow {
    margin: 15px;
  }

  .d-flex.gap-2 .btn {
    flex: 1;
  }
}

/* Ajustes para ver boleta */
@media (max-width: 768px) {
  
  .contenedor {
    margin: 20px 10px;
    padding: 20px 15px;
  }

  .titulo {
    font-size: 22px;
  }

  .contenedor h1 {
    font-size: 16px;
  }

  .boleta-body {
    flex-direction: column;
  }

  .boleta-info, .qr-box {
    width: 100%;
  }

  .campo {
    font-size: 16px;
  }

  .firmas {
    flex-direction: column;
    gap: 20px;
    margin-top: 40px;
  }

  .firma-izquierda, .firma-centro, .firma-derecha {
    width: 100%;
  }

  .enviar-btn button {
    width: 100%;
    padding: 15px;
  }
}

/* Mejorar táctil - áreas más grandes para tocar */
@media (hover: none) and (pointer: coarse) {
  
  .btn, a.btn {
    min-height: 44px; /* Tamaño mínimo recomendado por Apple */
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .form-control, .form-select {
    min-height: 44px;
  }
}

/* Prevenir zoom en inputs en iOS */
@supports (-webkit-touch-callout: none) {
  input, select, textarea {
    font-size: 16px !important;
  }
}



  </style>
</head>
<body>

  <nav class="navbar navbar-dark bg-success mb-4">
    <div class="container">
      <a href="../perfil_profesor.php" class="navbar-brand">PERFIL</a>
      <a href="index.php" class="navbar-brand">VOLVER</a>
    </div>
  </nav>
