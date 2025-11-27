<?php
$archivo = "turnos.csv";

// Crear CSV si no existe
if (!file_exists($archivo)) {
    $fp = fopen($archivo, "w");
    fputcsv($fp, ["numero","servicio","hora","estado"]);
    fclose($fp);
}

// Recibir datos
$codigo = $_POST["codigo"] ?? "";
$servicio = $_POST["servicio"] ?? "";
$hora = $_POST["hora"] ?? "";
$estado = strtolower($_POST["estado"] ?? "espera");

// Guardar en CSV
$fp = fopen($archivo, "a");
fputcsv($fp, [$codigo, $servicio, $hora, $estado]);
fclose($fp);
?>