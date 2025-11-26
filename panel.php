<?php
// panel.php
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel - Llamado</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    :root { --pink: #ffe6f0; --accent: #ff4da6; --card:#fff; }
    body { margin:0; font-family: Arial, Helvetica, sans-serif; background:var(--pink); color:#222; }
    .wrap { max-width:900px; margin:30px auto; padding:18px; background:var(--card); border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,.06); }
    h1 { color:var(--accent); }
    .ops { display:flex; gap:10px; margin-bottom:16px; }
    button { padding:10px 14px; border-radius:8px; border:none; cursor:pointer; font-weight:700; }
    .btn-c { background:#ff8fc4; color:white; }
    .btn-e { background:#ff66b3; color:white; }
    .btn-p { background:#ffb6d9; color:#70002a; }
    .display { margin-top:12px; padding:16px; border-radius:8px; background:#fff0f8; text-align:center; }
    .big { font-size:72px; font-weight:900; color:var(--accent); }
    .sub { font-size:1.05rem; color:#444; margin-top:6px; }
  </style>
</head>
<body>
  <div class="wrap">
    <h1>Panel de llamado</h1>

    <div class="ops">
      <button class="btn-p" onclick="llamar('P')">Llamar Preferente</button>
      <button class="btn-c" onclick="llamar('C')">Llamar Caja</button>
      <button class="btn-e" onclick="llamar('E')">Llamar Ejecutivo</button>
      <button style="margin-left:auto" onclick="finalizarActual()">Finalizar actual</button>
    </div>

    <div class="display">
      <div class="sub">Último llamado</div>
      <div id="codigo" class="big">—</div>
      <div id="detalle" class="sub"></div>
    </div>

    <div style="margin-top:12px">
      <button onclick="refrescarLista()">Refrescar lista</button>
    </div>

    <div id="lista" style="margin-top:14px"></div>
  </div>

<script>
let ultimo = null;

async function llamar(tipo) {
  const form = new FormData();
  form.append('action','llamar');
  form.append('tipo', tipo);
  const res = await fetch('api.php', { method:'POST', body: form });
  const j = await res.json();
  if (j.ok) {
    mostrar(j.turno);
  } else {
    alert(j.msg || j.error);
  }
}

function mostrar(turno) {
  ultimo = turno;
  document.getElementById('codigo').textContent = turno.codigo;
  document.getElementById('detalle').textContent = `${turno.tipo} • Generado: ${new Date(turno.creado_at).toLocaleString()}`;
  // voz
  if ('speechSynthesis' in window) {
    const msg = new SpeechSynthesisUtterance(`Se solicita el turno ${turno.codigo} en ${turno.tipo}`);
    window.speechSynthesis.cancel();
    window.speechSynthesis.speak(msg);
  }
  refrescarLista();
}

async function finalizarActual() {
  if (!ultimo) { alert('No hay turno en pantalla'); return; }
  const form = new FormData();
  form.append('action','finalizar');
  form.append('id', ultimo.id);
  const res = await fetch('api.php', { method:'POST', body: form });
  const j = await res.json();
  if (j.ok) {
    document.getElementById('codigo').textContent = '—';
    document.getElementById('detalle').textContent = '';
    ultimo = null;
    refrescarLista();
  } else {
    alert(j.msg || j.error);
  }
}

async function refrescarLista() {
  const res = await fetch('api.php?action=listar&limit=100');
  const j = await res.json();
  if (!j.ok) { document.getElementById('lista').innerText = j.msg || j.error; return; }
  let html = '<table style="width:100%;border-collapse:collapse"><tr><th>Cod</th><th>Tipo</th><th>Num</th><th>Estado</th><th>Creado</th></tr>';
  for (const t of j.lista) {
    html += `<tr>
      <td>${t.codigo}</td>
      <td>${t.tipo}</td>
      <td>${t.numero}</td>
      <td>${t.estado}</td>
      <td>${new Date(t.creado_at).toLocaleString()}</td>
    </tr>`;
  }
  html += '</table>';
  document.getElementById('lista').innerHTML = html;
}

// polling para mostrar último llamado si hay (cada 2.5s)
setInterval(async () => {
  try {
    const res = await fetch('api.php?action=ultimo');
    const j = await res.json();
    if (j.ok && j.ultimo) {
      // si es distinto al que tengo en pantalla, mostrarlo
      if (!ultimo || ultimo.id !== j.ultimo.id) mostrar(j.ultimo);
    }
  } catch(e) {}
}, 2500);

refrescarLista();
</script>
</body>
</html>
