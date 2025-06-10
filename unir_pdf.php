<?php 

require_once 'fpdf/fpdf.php';  // Incluye FPDF
require_once 'fpdi/src/autoload.php'; // Incluye FPDI

use setasign\Fpdi\Fpdi;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['files']['tmp_name'][0]) && $_FILES['files']['error'][0] == 0) {
    $pdf = new Fpdi();

    foreach ($_FILES['files']['tmp_name'] as $file) {
        if (is_uploaded_file($file) && mime_content_type($file) === 'application/pdf') {
            $pageCount = $pdf->setSourceFile($file);

            for ($i = 1; $i <= $pageCount; $i++) {
                $tplIdx = $pdf->importPage($i);
                $pdf->AddPage();
                $pdf->useTemplate($tplIdx, 10, 10, 190);
            }
        }
    }

    // Definir cabeceras para forzar la descarga
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="unido.pdf"');
    $pdf->Output('D', 'unido.pdf'); // Descargar el archivo
    exit;
} else {
    echo "No se han recibido archivos válidos.";
    exit;
}


?>




