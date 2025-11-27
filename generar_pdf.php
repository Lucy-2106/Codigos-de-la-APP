<?php
require_once __DIR__ . '/fpdf/fpdf.php';

$archivo = "turnos.csv";
if (!file_exists($archivo)) {
    die("No se encontró el archivo de turnos.");
}

$filas = array_map('str_getcsv', file($archivo));
$encabezado = array_shift($filas);

// Ordenar turnos por número
function ordenarPorNumero($turnos){
    $n = count($turnos);
    for($i=0;$i<$n-1;$i++){
        for($j=0;$j<$n-$i-1;$j++){
            if(intval(str_replace("T-","",$turnos[$j][0])) > intval(str_replace("T-","",$turnos[$j+1][0]))){
                $temp = $turnos[$j];
                $turnos[$j] = $turnos[$j+1];
                $turnos[$j+1] = $temp;
            }
        }
    }
    return $turnos;
}

$turnosOrdenados = ordenarPorNumero($filas);

// Crear PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->SetFillColor(255,214,231);

// Título principal
$pdf->SetTextColor(200,33,132);
$pdf->Cell(0,15,'Reporte de Todos los Turnos',0,1,'C');
$pdf->Ln(5);

// Iterar turnos y hacer un bloque por cada uno
foreach($turnosOrdenados as $t){
    $codigo  = $t[0];
    $servicio = $t[1];
    $hora    = $t[2];
    $estado  = $t[3];

    // Bloque de fondo rosita
    $pdf->SetFillColor(255,214,231);
    $pdf->Rect(10, $pdf->GetY(), 190, 40, 'F');

    // Código grande
    $pdf->SetFont('Arial','B',20);
    $pdf->SetTextColor(195,24,91);
    $pdf->SetXY(10, $pdf->GetY()+5);
    $pdf->Cell(190,10,$codigo,0,1,'C');

    // Servicio, estado y hora
    $pdf->SetFont('Arial','',14);
    $pdf->SetTextColor(0,0,0);
    $pdf->Cell(190,8,"Servicio: $servicio",0,1,'C');
    $pdf->Cell(190,8,"Estado: $estado",0,1,'C');
    $pdf->Cell(190,8,"Hora: $hora",0,1,'C');

    // Salto antes del siguiente turno
    $pdf->Ln(5);
}

// Pie de página
$pdf->SetY(-30);
$pdf->SetFont('Arial','I',10);
$pdf->SetTextColor(150,0,70);
$pdf->Cell(0,10,'Banco - Sistema de Turnos',0,0,'C');

// Descargar PDF
$pdf->Output('D','reporte_turnos.pdf');
?>