<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Sistema de Turnos</title>

<style>
    body {
        background: #ffd6e7; /* rosita */
        font-family: Arial, sans-serif;
        text-align: center;
        padding: 20px;
    }

    h1 {
        color: #d63384;
    }

    .btn {
        background: #ff4fa3;
        color: white;
        padding: 12px 20px;
        margin: 10px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 18px;
        text-decoration: none;
    }

    .btn:hover {
        background: #e63a90;
    }

    table {
        width: 90%;
        margin: auto;
        background: white;
        border-collapse: collapse;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 20px;
    }

    th {
        background: #ff7cb8;
        color: white;
        padding: 10px;
    }

    td {
        border: 1px solid #ffb0d6;
        padding: 10px;
    }

    #resultado {
        margin-top: 25px;
        padding: 20px;
        background: white;
        border-radius: 12px;
        width: 50%;
        margin-left: auto;
        margin-right: auto;
        box-shadow: 0px 0px 10px #ffb0d6;
    }

    .turno {
        font-size: 40px;
        font-weight: bold;
        color: #c2185b;
    }

    .small {
        font-size: 14px;
        color: #666;
    }

    .estado {
        font-weight: bold;
        font-size: 20px;
        margin-top: 10px;
        color: #ad1457;
    }
</style>

</head>
<body>

<h1>SISTEMA DE TURNOS - BANCO</h1>

<h3>Seleccione el tipo de servicio</h3>

<button class="btn" onclick="generarTurno('Caja')">Caja</button>
<button class="btn" onclick="generarTurno('Ejecutivo')">Ejecutivo</button>
<button class="btn" onclick="generarTurno('Otro Servicio')">Otro Servicio</button>

<!-- Tabla de turnos -->
<table>
    <thead>
        <tr>
            <th>Turno</th>
            <th>Servicio</th>
            <th>Hora</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody id="tablaTurnos"></tbody>
</table>

<!-- Resultado del turno generado -->
<div id="resultado"></div>

<script>
// Contador de turnos
let contador = 1;

function generarTurno(servicio) {

    let codigo = "T-" + contador.toString().padStart(3, "0");
    let hora = new Date().toLocaleString();
    let estado = "EN ESPERA";

    // ---------------------------
    // 1️⃣ Insertar en la tabla
    // ---------------------------
    document.getElementById("tablaTurnos").innerHTML += `
        <tr id="row_${codigo}">
            <td>${codigo}</td>
            <td>${servicio}</td>
            <td>${hora}</td>
            <td id="estado_${codigo}">${estado}</td>
        </tr>
    `;

    // ---------------------------
    // 2️⃣ Mostrar turno generado + botón PDF
    // ---------------------------
    document.getElementById("resultado").innerHTML = `
        <div class="turno">${codigo}</div>
        <div class="small">Servicio: ${servicio}</div>
        <div class="small">Generado: ${hora}</div>

        <div class="estado" id="estadoPanel">Estado: ${estado}</div>

        <br>
        <a class="btn" href="pdf_turno.php?codigo=${codigo}&servicio=${servicio}&hora=${hora}&estado=${estado}" target="_blank">
            Generar PDF
        </a>
    `;

    // ---------------------------
    // 3️⃣ Cambiar estado automáticamente después de 5 segundos
    // ---------------------------
    setTimeout(() => {
        document.getElementById("estado_" + codigo).innerHTML = "ATENDIENDO";
        document.getElementById("estadoPanel").innerHTML = "Estado: ATENDIENDO";
    }, 5000);

    contador++;
}
</script>

</body>
</html>
