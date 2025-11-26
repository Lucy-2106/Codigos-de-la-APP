<?php
// Leer turnos desde CSV
$archivo = "turnos.csv";
$filas = array_map(function($linea) {
    return str_getcsv($linea, ',', '"', '\\');
}, file($archivo));

// Quitar cabecera
$encabezado = array_shift($filas);

// FUNCIÓN: Bubble Sort por número de turno
function ordenarPorNumero($turnos) {
    $n = count($turnos);

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {

            // Convertimos a int para comparar bien
            if (intval($turnos[$j][0]) > intval($turnos[$j + 1][0])) {

                // Intercambiamos posiciones
                $temp = $turnos[$j];
                $turnos[$j] = $turnos[$j + 1];
                $turnos[$j + 1] = $temp;
            }
        }
    }

    return $turnos;
}

// Aplicar el ordenamiento
$turnosOrdenados = ordenarPorNumero($filas);
?>
<!DOCTYPE html>
<html>
    <div class="contenedor">
<head>
    <title>Turnos Banco</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<link rel="stylesheet" href="style.css">
<body>

<div class="card">
    <h2>Turnos Generados</h2>

    <table border="1" cellpadding="8">
    <tr>
        <th>Número</th>
        <th>Servicio</th>
        <th>Hora</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($turnosOrdenados as $t): ?>
    <tr>
        <td><?php echo $t[0]; ?></td>
        <td><?php echo $t[1]; ?></td>
        <td><?php echo $t[2]; ?></td>
        <td><?php echo $t[3]; ?></td>
        <td>
            <?php if ($t[3] == "espera"): ?>
                <a href="actualizar_turno.php?num=<?php echo $t[0]; ?>">
                    <button>Atender</button>
                </a>
            <?php else: ?>
                <span>✔ Atendido</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

    <br>

    <a href="generar_reporte.php">
        <form action="generar_pdf.php" method="post">
    <button type="submit">Generar informe PDF</button>
</form>
    </a>
</div>
</div>
</body>
</html>