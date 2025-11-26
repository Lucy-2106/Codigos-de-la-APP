<?php
// TurnoModel.php
require_once __DIR__ . '/storage.php';

class TurnoModel {
    private $store;

    public function __construct(Storage $store) {
        $this->store = $store;
    }

    // Genera un turno nuevo (P, C, E)
    public function generar(string $tipo): array {
        $tipo = strtoupper($tipo);
        if (!in_array($tipo, ['P','C','E'])) {
            throw new Exception("Tipo inválido");
        }

        // Leer y bloquear indirectamente a través de write (atomicidad)
        $data = $this->store->read();

        // aumentar secuencia
        if (!isset($data['secuencias'][$tipo])) $data['secuencias'][$tipo] = 0;
        $data['secuencias'][$tipo]++;
        $numero = $data['secuencias'][$tipo];

        $codigo = $this->formatoCodigo($tipo, $numero);

        $turno = [
            'id' => $this->generarId(),
            'tipo' => $tipo,
            'numero' => $numero,
            'codigo' => $codigo,
            'estado' => 'ESPERA',
            'creado_at' => date('c'),
            'llamado_at' => null,
            'finalizado_at' => null
        ];

        array_unshift($data['turnos'], $turno); // últimos al inicio
        $this->store->write($data);

        return $turno;
    }

    // Llamar siguiente turno en ESPERA para $tipo
    public function llamar(string $tipo): ?array {
        $tipo = strtoupper($tipo);
        if (!in_array($tipo, ['P','C','E'])) {
            throw new Exception("Tipo inválido");
        }

        $data = $this->store->read();

        // buscar el último creado más antiguo en ESPERA (recorrer reverso porque usamos unshift)
        $index = null;
        for ($i = count($data['turnos']) - 1; $i >= 0; $i--) {
            $t = $data['turnos'][$i];
            if ($t['tipo'] === $tipo && $t['estado'] === 'ESPERA') {
                $index = $i;
                break;
            }
        }

        if ($index === null) return null;

        $data['turnos'][$index]['estado'] = 'ATENDIENDO';
        $data['turnos'][$index]['llamado_at'] = date('c');
        $data['ultimo_llamado'] = $data['turnos'][$index];

        $this->store->write($data);

        return $data['turnos'][$index];
    }

    // Finalizar turno por id
    public function finalizar(int $id): ?array {
        $data = $this->store->read();
        foreach ($data['turnos'] as $i => $t) {
            if ($t['id'] === $id) {
                $data['turnos'][$i]['estado'] = 'FINALIZADO';
                $data['turnos'][$i]['finalizado_at'] = date('c');
                $this->store->write($data);
                return $data['turnos'][$i];
            }
        }
        return null;
    }

    // Listar turnos (opcional filtro)
    public function listar(string $tipo = null, string $estado = null, int $limit = 200): array {
        $data = $this->store->read();
        $list = $data['turnos'];
        $out = [];
        foreach ($list as $t) {
            if ($tipo && $t['tipo'] !== strtoupper($tipo)) continue;
            if ($estado && $t['estado'] !== strtoupper($estado)) continue;
            $out[] = $t;
            if (count($out) >= $limit) break;
        }
        return $out;
    }

    public function ultimoLlamado(): ?array {
        $data = $this->store->read();
        return $data['ultimo_llamado'] ?? null;
    }

    private function formatoCodigo($tipo, $numero) {
        return $tipo . '-' . str_pad($numero, 3, '0', STR_PAD_LEFT);
    }

    // Genera ID único simple
    private function generarId() {
        // microtime + aleatorio
        return intval(microtime(true) * 1000) + rand(0,999);
    }
}
