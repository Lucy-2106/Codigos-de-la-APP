<?php
// api.php
require_once __DIR__ . '/TurnoModel.php';
$store = new Storage();
$model = new TurnoModel($store);

header('Content-Type: application/json; charset=utf-8');

$action = $_REQUEST['action'] ?? null;

try {
    if ($action === 'generar') {
        $tipo = $_POST['tipo'] ?? $_GET['tipo'] ?? null;
        if (!$tipo) throw new Exception("Falta tipo");
        $turno = $model->generar($tipo);
        echo json_encode(['ok' => true, 'turno' => $turno]);
        exit;
    }

    if ($action === 'llamar') {
        $tipo = $_POST['tipo'] ?? $_GET['tipo'] ?? null;
        if (!$tipo) throw new Exception("Falta tipo");
        $turno = $model->llamar($tipo);
        if (!$turno) echo json_encode(['ok' => false, 'msg' => 'No hay turnos en espera']);
        else echo json_encode(['ok' => true, 'turno' => $turno]);
        exit;
    }

    if ($action === 'finalizar') {
        $id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
        if (!$id) throw new Exception("Falta id");
        $t = $model->finalizar($id);
        echo json_encode(['ok' => true, 'turno' => $t]);
        exit;
    }

    if ($action === 'listar') {
        $tipo = $_GET['tipo'] ?? null;
        $estado = $_GET['estado'] ?? null;
        $limit = intval($_GET['limit'] ?? 200);
        $lista = $model->listar($tipo, $estado, $limit);
        echo json_encode(['ok' => true, 'lista' => $lista]);
        exit;
    }

    if ($action === 'ultimo') {
        $t = $model->ultimoLlamado();
        echo json_encode(['ok' => true, 'ultimo' => $t]);
        exit;
    }

    echo json_encode(['ok' => false, 'msg' => 'Acción no reconocida']);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
