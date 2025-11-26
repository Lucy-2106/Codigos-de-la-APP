<?php
// storage.php
class Storage {
    private $file;

    public function __construct($file = __DIR__ . '/data/turnos.json') {
        $this->file = $file;
        $dir = dirname($this->file);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        if (!file_exists($this->file)) {
            file_put_contents($this->file, json_encode([
                'secuencias' => ['P' => 0, 'C' => 0, 'E' => 0],
                'turnos' => [],
                'ultimo_llamado' => null
            ], JSON_PRETTY_PRINT));
        }
    }

    // Lee con bloqueo compartido
    public function read(): array {
        $fp = fopen($this->file, 'r');
        if (!$fp) throw new Exception("No se puede abrir archivo de datos.");
        flock($fp, LOCK_SH);
        $contents = stream_get_contents($fp);
        flock($fp, LOCK_UN);
        fclose($fp);
        $data = json_decode($contents, true);
        return is_array($data) ? $data : [];
    }

    // Escribe con bloqueo exclusivo (sobrescribe)
    public function write(array $data): void {
        $fp = fopen($this->file, 'c+');
        if (!$fp) throw new Exception("No se puede abrir archivo de datos (escritura).");
        flock($fp, LOCK_EX);
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode($data, JSON_PRETTY_PRINT));
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);
    }
}
