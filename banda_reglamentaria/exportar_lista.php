<?php
require __DIR__ . '/../excel/vendor/autoload.php';
include("../conexion.php");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

// Limpiar buffer
if (ob_get_level()) ob_end_clean();

// Crear objeto Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Nombre del club arriba del encabezado
$clubNombre = "Club de Banda Reglamentaria";
$sheet->mergeCells('A1:Z1');
$sheet->setCellValue('A1', $clubNombre);
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Consulta para obtener todas las columnas y datos
$query = "SELECT * FROM banda_reglamentaria";
$result = mysqli_query($conn, $query);
if (!$result) die("Error en la consulta: " . mysqli_error($conn));

// Obtener nombres de columnas dinámicamente, excluyendo 'id'
$columnNames = [];
while ($fieldInfo = mysqli_fetch_field($result)) {
    if ($fieldInfo->name !== 'id') {
        $columnNames[] = $fieldInfo->name;
    }
}

// Escribir encabezados (fila 2)
$colIndex = 0;
foreach ($columnNames as $colName) {
    $cell = chr(65 + $colIndex) . '2'; // A2, B2, ...
    $sheet->setCellValue($cell, ucfirst($colName));

    // Estilo encabezado
    $sheet->getStyle($cell)->getFont()->setBold(true)->setColor(new Color(Color::COLOR_WHITE))->setSize(12);
    $sheet->getStyle($cell)->getFill()->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setARGB('FF1F497D');
    $sheet->getStyle($cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle($cell)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

    $colIndex++;
}

// Volvemos a ejecutar la consulta porque mysqli_fetch_field() ya consumió el resultado
$result = mysqli_query($conn, $query);

// Escribir datos a partir de la fila 3
$rowNum = 3;
while ($row = mysqli_fetch_assoc($result)) {
    $colIndex = 0;
    foreach ($columnNames as $colName) {
        $cell = chr(65 + $colIndex) . $rowNum;
        $sheet->setCellValueExplicit($cell, (string)$row[$colName], DataType::TYPE_STRING);
        $sheet->getStyle($cell)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $colIndex++;
    }
    $rowNum++;
}

// Ajustar ancho de columnas automáticamente
foreach (range('A', chr(64 + count($columnNames))) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Nombre del archivo
$filename = "lista_alumnos_" . date("Y-m-d_H-i-s") . ".xlsx";

// Cabeceras para la descarga
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

// Exportar a Excel
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
