<?php
require_once __DIR__ . 'C:\xampp\htdocs\MIMI\libs\fpdf\fpdf.php';

// Obtener datos del GET
$codigo  = $_GET['codigo'] ?? 'SIN-CODIGO';
$servicio = $_GET['servicio'] ?? 'N/A';
$hora    = $_GET['hora'] ?? date('d/m/Y H:i:s');
$estado  = $_GET['estado'] ?? 'EN ESPERA';

// Crear PDF
$pdf = new FPDF();
$pdf->AddPage();

// Fondo rosita claro
$pdf->SetFillColor(255, 214, 231); // rosita pastel
$pdf->Rect(0,0,210,297,'F'); // llenar página

// Título
$pdf->SetFont('Arial','B',20);
$pdf->SetTextColor(200,33,132);
$pdf->Cell(0,15,'TURNO GENERADO',0,1,'C');

// Salto
$pdf->Ln(10);

// Código del turno grande
$pdf->SetFont('Arial','B',36);
$pdf->SetTextColor(195,24,91);
$pdf->Cell(0,20,$codigo,0,1,'C');

// Servicio
$pdf->SetFont('Arial','',18);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,10,"Servicio: $servicio",0,1,'C');

// Estado
$pdf->Cell(0,10,"Estado: $estado",0,1,'C');

// Hora
$pdf->Cell(0,10,"Hora de generación: $hora",0,1,'C');

// Pie de página
$pdf->SetY(-30);
$pdf->SetFont('Arial','I',10);
$pdf->SetTextColor(150,0,70);
$pdf->Cell(0,10,'Gracias por su preferencia',0,0,'C');

$pdf->Output();
