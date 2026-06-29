<?php
namespace MusicXpert\engine;

use PDO;

class Inference {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function fetchDatabaseKnowledge() {
        // Obtenemos los géneros y los formateamos para JS
        $queryGeneros = $this->pdo->query("SELECT * FROM generos")->fetchAll(PDO::FETCH_ASSOC);
        $generos = [];
        foreach($queryGeneros as $row) {
            $generos[$row['id_clave']] = [
                'nombre' => $row['nombre_display'],
                'bpmMin' => (int)$row['bpm_min'], 'bpmMax' => (int)$row['bpm_max'],
                'key' => $row['key_base'], 'feel' => $row['feel'], 'sub' => $row['sub_bass'],
                'compRatio' => (int)$row['comp_ratio'], 'revWet' => (int)$row['rev_wet'],
                'attack' => (int)$row['attack'], 'release' => (int)$row['release_ms']
            ];
        }

        // Obtenemos los moods
        $queryMoods = $this->pdo->query("SELECT * FROM moods")->fetchAll(PDO::FETCH_ASSOC);
        $moods = [];
        foreach($queryMoods as $row) {
            $moods[$row['id_clave']] = [
                'nombre' => $row['nombre_display'],
                'scale' => $row['scale_base'],
                'modes' => explode(',', $row['modos']),
                'chords' => $row['chords'],
                'paleta' => $row['paleta']
            ];
        }

        // Obtenemos las reglas
        $queryReglas = $this->pdo->query("SELECT * FROM reglas")->fetchAll(PDO::FETCH_ASSOC);
        $reglas = [];
        foreach($queryReglas as $row) {
            $reglas[] = [
                'cond' => $row['condicion'],
                'cons' => $row['consecuencia'],
                'conf' => (int)$row['certeza']
            ];
        }

        return [
            'generos' => $generos,
            'moods' => $moods,
            'reglas' => $reglas
        ];
    }
}