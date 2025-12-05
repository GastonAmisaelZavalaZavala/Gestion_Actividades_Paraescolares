<?php
// importar_lista.php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use PhpOffice\PhpSpreadsheet\IOFactory;

include("../conexion.php");

// Ruta al autoload de PhpSpreadsheet
$autoload = __DIR__ . '/../excel/vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

$mensaje = "";

// Definir tablas permitidas y sus columnas
$tablas_permitidas = [
    'basquetbol_varonil' => ['Nombre', 'Matricula', 'Semestre_y_Grupo', 'Especialidad'],
    
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo'])) {
    $tabla = $_POST['tabla_destino'] ?? 'basquetbol_varonil';
    if (!isset($tablas_permitidas[$tabla])) {
        die("Tabla no permitida.");
    }

    $columnas = $tablas_permitidas[$tabla];
    $placeholders = implode(',', array_fill(0, count($columnas), '?'));
    $consulta = "INSERT INTO $tabla (" . implode(',', $columnas) . ") VALUES ($placeholders)";

    $stmt = mysqli_prepare($conn, $consulta);
    if (!$stmt) {
        die("Error preparando consulta: " . mysqli_error($conn));
    }

    $rutaTmp = $_FILES['archivo']['tmp_name'];
    $nombreOriginal = $_FILES['archivo']['name'];
    $ext = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

    $insertados = 0;
    $saltados = 0;

    // Función para ejecutar bind y execute dinámicamente
    function ejecutar_import($stmt, $tipos, $valores) {
        mysqli_stmt_bind_param($stmt, $tipos, ...$valores);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_affected_rows($stmt) > 0 ? 1 : 0;
    }

    if ($ext === 'csv') {
        if (($handle = fopen($rutaTmp, "r")) !== false) {
            $fila = 0;
            while (($data = fgetcsv($handle, 10000, ",")) !== false) {
                if ($fila++ === 0) continue; // Saltar encabezado

                $valores = array_map(fn($i) => trim($data[$i] ?? ''), array_keys($columnas));

                if ($valores[0] === '') { $saltados++; continue; }

                // Generar cadena de tipos: "s" para string, "i" para integer (puedes ajustar según tabla)
                $tipos = str_repeat('s', count($valores));

                $insertados += ejecutar_import($stmt, $tipos, $valores);
            }
            fclose($handle);
            $mensaje = "Importación CSV completa. Insertados: $insertados. Filas vacías/omitidas: $saltados.";
        } else {
            $mensaje = "No se pudo abrir el archivo CSV.";
        }
    } elseif (in_array($ext, ['xlsx', 'xls'])) {
        if (!class_exists('\PhpOffice\PhpSpreadsheet\IOFactory')) {
            $mensaje = "PhpSpreadsheet no está disponible. Ejecuta: composer require phpoffice/phpspreadsheet";
        } else {
            try {
                $spreadsheet = IOFactory::load($rutaTmp);
                $hoja = $spreadsheet->getActiveSheet();
                $filas = $hoja->toArray();

                foreach ($filas as $i => $cols) {
                    if ($i === 0) continue; // Saltar encabezado

                    $valores = array_map(fn($i) => trim($cols[$i] ?? ''), array_keys($columnas));

                    if ($valores[0] === '') { $saltados++; continue; }

                    $tipos = str_repeat('s', count($valores));
                    $insertados += ejecutar_import($stmt, $tipos, $valores);
                }
                $mensaje = "Importación Excel completa. Insertados: $insertados. Filas vacías/omitidas: $saltados.";
            } catch (Throwable $e) {
                $mensaje = "Error leyendo Excel: " . $e->getMessage();
            }
        }
    } else {
        $mensaje = "Formato no soportado. Sube un archivo .csv o .xlsx";
    }

    mysqli_stmt_close($stmt);
}
?>

<style>
body {
    background-image: url('../images/fondo.jpg');
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
}
</style>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="../images/iconos/baloncesto.ico" type="image/png">
    <title>Importar Lista</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5" style="max-width: 700px;">
    <div class="card shadow">
        <div class="card-header bg-success text-white text-center">
            <strong>Importar lista de alumnos</strong>
        </div>
        <div class="card-body">
            <?php if (!empty($mensaje)): ?>
                <div class="alert alert-info"><?= htmlspecialchars($mensaje) ?></div>
            <?php endif; ?>

            <p class="mb-3">
                Formato esperado (encabezados en la primera fila):
                <code><?= implode(' | ', $tablas_permitidas['basquetbol_varonil']) ?></code>
            </p>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Archivo (.csv o .xlsx)</label>
                    <input type="file" name="archivo" class="form-control" accept=".csv,.xlsx,.xls" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success w-50">Importar</button>
                    <a href="index.php" class="btn btn-secondary w-50">Volver</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
