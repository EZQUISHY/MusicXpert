<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use MusicXpert\config\Conexion;
use MusicXpert\engine\Inference;

if (file_exists(__DIR__ . '/../.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->load();
}

$pdo = Conexion::getConexion();
$motor = new Inference($pdo);

$kb_data = $motor->fetchDatabaseKnowledge();

$json_generos = json_encode($kb_data['generos']);
$json_moods = json_encode($kb_data['moods']);
$json_reglas = json_encode($kb_data['reglas']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>MUSICXPERT - IA (Data-Driven)</title>
  <style>

    * { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --ink: #0a0a0f; --ink2: #12121a; --ink3: #1c1c28; --ink4: #252535;
      --purple: #8b5cf6; --purple-dim: #4c2d8a; --purple-glow: #a78bfa;
      --amber: #f59e0b; --cyan: #06b6d4; --green: #10b981; --red: #ef4444;
      --text1: #f1f0ff; --text2: #a8a4c8; --text3: #6b6888;
      --border: rgba(139,92,246,0.2); --border2: rgba(139,92,246,0.08);
    }
    body { background: transparent; }
    #app {
      font-family: 'JetBrains Mono', 'Consolas', monospace;
      background: linear-gradient(160deg, #0d0d18 0%, #080810 60%, #0a0a14 100%);
      border-radius: 16px; min-height: 600px; overflow: hidden;
      border: 1px solid var(--border); color: var(--text1); padding-bottom: 24px;
    }
    .header {
      background: linear-gradient(90deg, #0f0f1e 0%, #16103a 50%, #0f0f1e 100%);
      border-bottom: 1px solid var(--border); padding: 16px 24px; display: flex; align-items: center; gap: 16px;
    }
    .logo { display: flex; align-items: center; gap: 10px; }
    .logo-mark {
      width: 36px; height: 36px; background: var(--purple); border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-size: 18px; font-weight: 700; color: #fff; letter-spacing: -1px; flex-shrink: 0;
    }
    .logo-text { font-size: 15px; font-weight: 600; color: var(--text1); letter-spacing: 2px; }
    .logo-sub { font-size: 10px; color: var(--text3); letter-spacing: 3px; margin-top: 1px; }
    .viz-container { margin-left: auto; display: flex; align-items: center; gap: 2px; }
    .viz-bar { width: 3px; background: var(--purple); border-radius: 2px; animation: pulse 0s ease-in-out infinite alternate; opacity: 0.8;}
    @keyframes pulse { from { transform: scaleY(0.15); } to { transform: scaleY(1); } }
    .status-pill {
      display: flex; align-items: center; gap: 6px; background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3);
      border-radius: 20px; padding: 4px 12px; font-size: 11px; color: var(--green); letter-spacing: 1px;
    }
    .status-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--green); animation: blink 2s infinite; }
    @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }
    .tabs { display: flex; gap: 4px; padding: 12px 24px 0; border-bottom: 1px solid var(--border2); }
    .tab {
      padding: 8px 16px; font-size: 11px; letter-spacing: 1.5px; font-weight: 500;
      color: var(--text3); cursor: pointer; border-bottom: 2px solid transparent;
      transition: all 0.2s; background: none; border-left: none; border-right: none; border-top: none;
    }
    .tab:hover { color: var(--text2); }
    .tab.active { color: var(--purple-glow); border-bottom-color: var(--purple); }
    .panel { display: none; padding: 20px 24px; }
    .panel.active { display: block; }
    .section-title { font-size: 10px; letter-spacing: 2px; color: var(--text3); margin-bottom: 12px; text-transform: uppercase; }
    .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .grid3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }
    .card { background: var(--ink3); border: 1px solid var(--border2); border-radius: 10px; padding: 14px; }
    .card-label { font-size: 10px; color: var(--text3); letter-spacing: 1.5px; margin-bottom: 8px; }
    select, input[type=range] {
      background: var(--ink4); border: 1px solid var(--border); border-radius: 6px;
      color: var(--text1); font-family: inherit; font-size: 12px; padding: 7px 10px; width: 100%; outline: none; cursor: pointer;
    }
    select:focus { border-color: var(--purple); }
    input[type=range] { padding: 0; height: 4px; -webkit-appearance: none; appearance: none; background: var(--ink4); cursor: pointer; }
    input[type=range]::-webkit-slider-thumb { -webkit-appearance: none; width: 14px; height: 14px; border-radius: 50%; background: var(--purple); cursor: pointer;}
    .range-row { display: flex; align-items: center; gap: 10px; margin-top: 6px; }
    .btn {
      background: var(--purple); border: none; border-radius: 8px; color: #fff;
      font-family: inherit; font-size: 12px; font-weight: 600; letter-spacing: 1px;
      padding: 10px 20px; cursor: pointer; transition: all 0.2s;
    }
    .btn:hover { background: var(--purple-glow); transform: translateY(-1px); }
    .result-block { background: var(--ink2); border: 1px solid var(--border); border-radius: 10px; padding: 16px; margin-top: 16px; display: none; }
    .result-block.show { display: block; }
    .result-title { font-size: 11px; color: var(--purple-glow); letter-spacing: 2px; margin-bottom: 12px; }
    .result-row { display: flex; justify-content: space-between; align-items: center; padding: 7px 0; border-bottom: 1px solid var(--border2); }
    .result-row:last-child { border-bottom: none; }
    .result-key { font-size: 11px; color: var(--text3); }
    .result-val { font-size: 12px; color: var(--text1); font-weight: 500; }
    .tag {
      display: inline-block; background: rgba(139,92,246,0.15); border: 1px solid rgba(139,92,246,0.3);
      border-radius: 4px; padding: 2px 8px; font-size: 10px; color: var(--purple-glow); letter-spacing: 0.5px;
    }
    .tag.amber { background: rgba(245,158,11,0.1); border-color: rgba(245,158,11,0.3); color: var(--amber); }
    .tag.cyan { background: rgba(6,182,212,0.1); border-color: rgba(6,182,212,0.3); color: var(--cyan); }
    .tag.green { background: rgba(16,185,129,0.1); border-color: rgba(16,185,129,0.3); color: var(--green); }
    .tag.red { background: rgba(239,68,68,0.1); border-color: rgba(239,68,68,0.3); color: var(--red); }
    .inference-log {
      background: var(--ink); border: 1px solid var(--border2); border-radius: 8px;
      padding: 12px; font-size: 11px; color: var(--text3); line-height: 1.8; max-height: 120px; overflow-y: auto; margin-top: 12px;
    }
    .log-line .ok { color: var(--green); }
    .log-line .warn { color: var(--amber); }
    .log-line .info { color: var(--cyan); }
    .log-line .val { color: var(--purple-glow); }
    .kb-table { width: 100%; border-collapse: collapse; font-size: 11px; }
    .kb-table th { text-align: left; color: var(--text3); font-weight: 500; letter-spacing: 1px; padding: 6px 8px; border-bottom: 1px solid var(--border); }
    .kb-table td { padding: 7px 8px; border-bottom: 1px solid var(--border2); color: var(--text2); }
    .kb-table tr:hover td { background: var(--ink3); }
    .kb-table td:first-child { color: var(--purple-glow); }
    .confidence-bar { height: 4px; border-radius: 2px; background: var(--ink4); margin-top: 8px; overflow: hidden; }
    .confidence-fill { height: 100%; border-radius: 2px; background: var(--purple); transition: width 0.5s; }
    .chord-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; margin-top: 8px; }
    .chord-pill {
      background: var(--ink4); border: 1px solid var(--border); border-radius: 6px; padding: 8px 6px; text-align: center;
      font-size: 11px; cursor: pointer; transition: all 0.2s; color: var(--text2);
    }
    .chord-pill:hover { border-color: var(--purple); color: var(--purple-glow); }
    .chord-pill.active { background: rgba(139,92,246,0.2); border-color: var(--purple); color: var(--purple-glow); }
    .rec-item { display: flex; align-items: flex-start; gap: 10px; padding: 10px 0; border-bottom: 1px solid var(--border2); }
    .rec-item:last-child { border-bottom: none; }
    .rec-num { font-size: 18px; font-weight: 700; color: var(--purple-dim); line-height: 1; min-width: 28px; }
    .rec-text { font-size: 12px; color: var(--text2); line-height: 1.6; }
    .rec-text strong { color: var(--text1); font-weight: 500; }
    .plugin-row { display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 7px; background: var(--ink3); margin-bottom: 6px; border: 1px solid var(--border2); }
    .plugin-icon { font-size: 18px; width: 28px; text-align: center; }
    .plugin-name { font-size: 12px; color: var(--text1); flex: 1; }
    .plugin-type { font-size: 10px; color: var(--text3); }
    .scrollable { max-height: 340px; overflow-y: auto; padding-right: 4px; }
    .scrollable::-webkit-scrollbar { width: 4px; }
    .scrollable::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }
    .two-col { display: grid; grid-template-columns: 260px 1fr; gap: 16px; }
    .chain-arrow { text-align: center; color: var(--purple-dim); font-size: 16px; padding: 2px 0; }
  </style>
</head>
<body>

<div id="app">
  <div class="header">
    <div class="logo">
      <div class="logo-mark">♩</div>
      <div>
        <div class="logo-text">MUSICXPERT</div>
        <div class="logo-sub">EXPERT SYSTEM v2.0 (DB-DRIVEN)</div>
      </div>
    </div>
    <div class="viz-container" id="vizBars"></div>
    <div class="status-pill"><div class="status-dot"></div>MYSQL CONECTADO</div>
  </div>

  <div class="tabs">
    <button class="tab active" onclick="switchTab('consulta')">CONSULTA</button>
    <button class="tab" onclick="switchTab('armonia')">ARMONÍA</button>
    <button class="tab" onclick="switchTab('mixing')">MIXING</button>
    <button class="tab" onclick="switchTab('base')">BASE DE CONOCIMIENTO</button>
  </div>

  <div class="panel active" id="tab-consulta">
    <div class="two-col">
      <div>
        <p class="section-title">PARÁMETROS DEL PROYECTO</p>
        <div style="display:flex;flex-direction:column;gap:10px;">
          <div class="card">
            <div class="card-label">GÉNERO MUSICAL</div>
            <select id="genero" onchange="updateUI()">
              <option value="">— Seleccionar —</option>
              <?php foreach($kb_data['generos'] as $key => $val): ?>
                <option value="<?= $key ?>"><?= htmlspecialchars($val['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="card">
            <div class="card-label">ESTADO EMOCIONAL / MOOD</div>
            <select id="mood" onchange="updateUI()">
              <option value="">— Seleccionar —</option>
              <?php foreach($kb_data['moods'] as $key => $val): ?>
                <option value="<?= $key ?>"><?= htmlspecialchars($val['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="card">
            <div class="card-label">NIVEL DE EXPERIENCIA</div>
            <select id="nivel">
              <option value="principiante">Principiante</option>
              <option value="intermedio">Intermedio</option>
              <option value="avanzado">Avanzado</option>
            </select>
          </div>
          <div class="card">
            <div class="card-label">BPM OBJETIVO <span id="bpmLabel" style="color:var(--purple-glow);font-size:13px;font-weight:600;">120</span></div>
            <div class="range-row">
              <input type="range" min="60" max="200" value="120" id="bpmSlider" oninput="document.getElementById('bpmLabel').textContent=this.value">
            </div>
          </div>
          <button class="btn" style="width:100%;margin-top:4px" onclick="runInference()">
            ▶ EJECUTAR MOTOR (IA)
          </button>
        </div>
      </div>
      <div>
        <p class="section-title">DIAGNÓSTICO Y RECOMENDACIONES</p>
        <div id="resultBlock" class="result-block">
          <div class="result-title">CONCLUSIONES DEL MOTOR DE INFERENCIA</div>
          <div id="resultRows"></div>
          <div class="inference-log" id="logArea"></div>
        </div>
        <div id="recsBlock" class="result-block" style="margin-top:12px">
          <div class="result-title">PLAN DE ACCIÓN — <span id="recCount"></span> RECOMENDACIONES</div>
          <div id="recsList" class="scrollable"></div>
        </div>
        <div id="pluginsBlock" class="result-block" style="margin-top:12px">
          <div class="result-title">CADENA DE SEÑAL RECOMENDADA</div>
          <div id="pluginsList"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="panel" id="tab-armonia">
    <div class="grid2" style="margin-bottom:16px">
      <div class="card">
        <div class="card-label">TONALIDAD RAÍZ</div>
        <select id="rootNote" onchange="buildChords()">
          <option>C</option><option>C#/Db</option><option>D</option><option>D#/Eb</option>
          <option>E</option><option>F</option><option>F#/Gb</option><option>G</option>
          <option>G#/Ab</option><option>A</option><option>A#/Bb</option><option>B</option>
        </select>
      </div>
      <div class="card">
        <div class="card-label">ESCALA / MODO</div>
        <select id="scaleType" onchange="buildChords()">
          <option value="mayor">Mayor (Jónico)</option>
          <option value="menor">Menor Natural (Eólico)</option>
          <option value="dorico">Dórico</option>
          <option value="frigio">Frigio</option>
          <option value="lidio">Lidio</option>
          <option value="mixolidio">Mixolidio</option>
          <option value="locrio">Locrio</option>
          <option value="pent_mayor">Pentatónica Mayor</option>
          <option value="pent_menor">Pentatónica Menor</option>
          <option value="blues">Blues</option>
        </select>
      </div>
    </div>
    <div class="two-col">
      <div>
        <p class="section-title">NOTAS DE LA ESCALA</p>
        <div class="card" style="margin-bottom:12px">
          <div class="chord-grid" id="scaleNotes"></div>
        </div>
        <p class="section-title">ACORDES DIATÓNICOS</p>
        <div class="card">
          <div class="chord-grid" id="chordGrid"></div>
        </div>
      </div>
      <div>
        <p class="section-title">ANÁLISIS ARMÓNICO</p>
        <div id="harmonyAnalysis" class="card">
          <p style="font-size:12px;color:var(--text3);text-align:center;padding:20px">← Selecciona escala y raíz</p>
        </div>
        <p class="section-title" style="margin-top:14px">PROGRESIONES POPULARES</p>
        <div id="progressions" class="card">
          <p style="font-size:12px;color:var(--text3);text-align:center;padding:20px">Selecciona una escala</p>
        </div>
      </div>
    </div>
  </div>

  <div class="panel" id="tab-mixing">
    <div class="grid2" style="margin-bottom:16px">
      <div class="card">
        <div class="card-label">INSTRUMENTO / FUENTE</div>
        <select id="instrumento" onchange="updateMixing()">
          <option value="">— Seleccionar —</option>
          <option value="kick">Kick / Bombo</option>
          <option value="snare">Snare / Caja</option>
          <option value="hihat">Hi-Hat / Platillos</option>
          <option value="bass">Bajo / Sub-bass</option>
          <option value="lead">Lead / Melodía</option>
          <option value="pad">Pad / Atmósfera</option>
          <option value="voz">Voz / Vocal</option>
          <option value="guitar">Guitarra</option>
        </select>
      </div>
      <div class="card">
        <div class="card-label">PROBLEMA DETECTADO</div>
        <select id="problema" onchange="updateMixing()">
          <option value="">— Seleccionar —</option>
          <option value="opaco">Sonido opaco / sin brillo</option>
          <option value="exceso_grave">Exceso de graves / barro</option>
          <option value="aspero">Sonido áspero / agresivo</option>
          <option value="delgado">Sonido delgado / sin cuerpo</option>
          <option value="mascarado">Se pierde en la mezcla</option>
          <option value="sibilante">Sibilancias / chirrido</option>
          <option value="dinamica">Sin dinámica / aplastado</option>
          <option value="espacio">Sin profundidad / plano</option>
        </select>
      </div>
    </div>
    <div id="mixResult" style="display:none">
      <div class="two-col">
        <div>
          <p class="section-title">CADENA DE PROCESADO</p>
          <div id="chainList"></div>
        </div>
        <div>
          <p class="section-title">PARÁMETROS INICIALES</p>
          <div id="eqParams" class="card scrollable" style="max-height:280px"></div>
        </div>
      </div>
      <div class="result-block show" style="margin-top:14px">
        <div class="result-title">EXPLICACIÓN DEL EXPERTO</div>
        <div id="mixExplain" style="font-size:12px;color:var(--text2);line-height:1.8"></div>
      </div>
    </div>
  </div>

  <div class="panel" id="tab-base">
    <div class="grid2" style="gap:16px">
      <div>
        <p class="section-title">REGLAS DE PRODUCCIÓN (IMPORTADAS DE MYSQL)</p>
        <div class="scrollable" style="max-height:320px">
          <table class="kb-table" id="kbTable"><thead><tr><th>CONDICIÓN</th><th>CONSECUENCIA</th><th>CONF.</th></tr></thead><tbody></tbody></table>
        </div>
      </div>
      <div>
        <p class="section-title">INTERVALOS — TABLA DE REFERENCIA</p>
        <div class="scrollable" style="max-height:160px">
          <table class="kb-table"><thead><tr><th>INTERVALO</th><th>SEMITONOS</th><th>CALIDAD</th></tr></thead>
          <tbody id="intervalTable"></tbody></table>
        </div>
        <p class="section-title" style="margin-top:14px">FRECUENCIAS CRÍTICAS (EQ)</p>
        <div class="scrollable" style="max-height:120px">
          <table class="kb-table"><thead><tr><th>RANGO</th><th>HZ</th><th>FUNCIÓN</th></tr></thead>
          <tbody id="freqTable"></tbody></table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>

//PUENTE ENTRE PHP Y JS
const dbGeneros = <?= $json_generos ?>;
const dbMoods = <?= $json_moods ?>;
const dbRules = <?= $json_reglas ?>;

const KB = {

  genreParams: dbGeneros,
  moodMap: dbMoods,
  rules: dbRules,
  
  scales: {
    mayor:      [0,2,4,5,7,9,11], menor:      [0,2,3,5,7,8,10],
    dorico:     [0,2,3,5,7,9,10], frigio:     [0,1,3,5,7,8,10],
    lidio:      [0,2,4,6,7,9,11], mixolidio:  [0,2,4,5,7,9,10],
    locrio:     [0,1,3,5,6,8,10], pent_mayor: [0,2,4,7,9],
    pent_menor: [0,3,5,7,10],     blues:      [0,3,5,6,7,10],
  },
  chordQualities: {
    mayor:    ['I','ii','iii','IV','V','vi','vii°'],
    menor:    ['i','ii°','III','iv','v','VI','VII'],
    dorico:   ['i','ii','III','IV','v','vi°','VII'],
    frigio:   ['i','II','III','iv','v°','VI','vii'],
    lidio:    ['I','II','iii','iv°','V','vi','vii'],
    mixolidio:['I','ii','iii°','IV','v','vi','VII'],
  },
  noteNames: ['C','C#','D','D#','E','F','F#','G','G#','A','A#','B'],
  intervals: [
    ['Unísono','0','Consonante — perfecto'], ['Segunda menor','1','Disonante — tensión extrema'],
    ['Segunda mayor','2','Disonante — paso melódico'], ['Tercera menor','3','Consonante — acorde menor'],
    ['Tercera mayor','4','Consonante — acorde mayor'], ['Cuarta justa','5','Consonante — perfecto'],
    ['Tritono','6','Disonante — máxima tensión'], ['Quinta justa','7','Consonante — muy estable'],
    ['Sexta menor','8','Consonante — suave'], ['Sexta mayor','9','Consonante — brillante'],
    ['Séptima menor','10','Disonante — dominante'], ['Séptima mayor','11','Disonante — leading tone'],
    ['Octava','12','Consonante — perfecto'],
  ],
  freqs: [
    ['Sub-bass','20–80 Hz','Bombo, 808, presión física'], ['Graves','80–200 Hz','Cuerpo del bajo, calor'],
    ['Bajos medios','200–500 Hz','Barro, calidez o enturbiamiento'], ['Medios','500–2k Hz','Presencia, nasalidad, voz'],
    ['Altos medios','2k–5k Hz','Ataque, claridad, agresividad'], ['Presencia','5k–10k Hz','Brillo, definición, aire'],
    ['Aire','10k–20k Hz','Shimmer, espacialidad, seda'],
  ],
  mixChains: {
    kick:  ['High-Pass @30Hz','Refuerzo transiente @3kHz','Compresión 6:1 fast attack','Limitador de pico','Saturación suave'],
    snare: ['High-Pass @100Hz','Cuerpo @200Hz o cut','Transiente @3–5kHz','Compresión 5:1','Reverb corta (plate)'],
    hihat: ['High-Pass @3kHz','De-essing @8–12kHz','Compresión suave 2:1','EQ abierto @10kHz'],
    bass:  ['High-Pass @30Hz','Sub-boost @60–80Hz','Cuerpo @100–200Hz','Compresión 4:1 fast','Distorsión armónica suave'],
    lead:  ['High-Pass @100Hz','Presencia @3–5kHz','Reverb 15–25% wet','Delay sincronizado','Compresión 3:1'],
    pad:   ['High-Pass @200Hz','Reverb 40–60% wet','Chorus/Phaser','Compresión lenta 2:1','Stereo imager'],
    voz:   ['High-Pass @80Hz','De-esser @6–9kHz','Comp 4:1 attack 15ms','EQ presencia @3kHz','Reverb + delay'],
    guitar:['High-Pass @80Hz','Cut medios @400Hz','Crunch @2–3kHz','Comp 3:1','Ambience reverb'],
  },
  mixProblems: {
    opaco:        { tips:'Realza 8–12kHz para aire y brillo. Revisa si hay acumulación en 200–400Hz que genere opacidad.', params:[['HP Filter','<80Hz'],['Shelf altos','+3dB @ 10kHz'],['Bell cut','-2dB @ 300Hz']] },
    exceso_grave: { tips:'Aplica high-pass filter. Identifica la frecuencia fundamental del problema (sweep & cut). Activa sidechain con el kick.', params:[['HP Filter','<80–120Hz'],['Bell cut','-4dB @ 200Hz'],['Sidechain','Ratio 4:1']] },
    aspero:       { tips:'Corte dinámico en 2–4kHz. Suaviza la saturación si la hay.', params:[['Dyn cut','-3dB @ 3kHz'],['Comp paralela','30% mix'],['Saturación','<1%']] },
    delgado:      { tips:'Refuerza el cuerpo en 100–200Hz. Añade saturación de 2° armónico para riqueza.', params:[['Bell boost','+3dB @ 120Hz'],['Saturación','5–10%'],['Comp suave','2:1 slow']] },
    mascarado:    { tips:'EQ en partes frecuentes donde compite. Automatiza volumen. Considera reverb corta para diferenciación espacial.', params:[['Dyn EQ','vs frecuencias rivales'],['Reverb corta','10% wet'],['Stereo width','ensanchar']] },
    sibilante:    { tips:'De-esser multibanda en 5–9kHz. Evita cortes estáticos que oscurezcan el sonido.', params:[['De-esser','5–9kHz dinámico'],['Threshold','-18 a -12dBFS'],['Ratio','4–6:1']] },
    dinamica:     { tips:'Compresión paralela (New York style). Reduce ratio, aumenta attack.', params:[['Comp paralela','50% wet'],['Ratio','3:1 max'],['Attack lento','30–50ms']] },
    espacio:      { tips:'Reverb de habitación pequeña para profundidad. Delay corto (Haas effect).', params:[['Reverb room','15–30% wet'],['Delay Haas','<30ms'],['Filtro reverb','HP 200Hz']] },
  },
  progressions: {
    mayor:    [['I–IV–V–I','Clásica cadencia perfecta'],['I–V–vi–IV','Pop contemporáneo (Axis)'],['I–vi–IV–V','Doo-wop / 50s'],['ii–V–I','Jazz cadencia']],
    menor:    [['i–VII–VI–VII','Andaluza / Rock'],['i–IV–VII–III','Doom / Dark pop'],['i–VI–III–VII','Cinematic menor'],['i–v–VI–III','Melancólica progresiva']],
    dorico:   [['i–IV–i–IV','Funk/soul groove'],['i–ii–IV–i','Jazz-fusion modal'],['i–VII–IV–i','Rock progresivo']],
    frigio:   [['i–II–i–II','Flamenco clásico'],['i–bII–i','Metal djent'],['i–bII–bVII–i','Medio-oriente']],
    lidio:    [['I–II–I–II','Soundtracks Zimmer'],['I–II–vi–IV','Neo-soul elevado'],['I–V–II–IV','Euforia cinematográfica']],
    mixolidio:[['I–VII–IV–I','Rock clásico (Beatles)'],['I–IV–VII–I','Blues-rock'],['I–ii–VII–I','Funk moderno']],
  }
};

function initViz() {
  const c = document.getElementById('vizBars');
  c.innerHTML = '';
  const heights = [6,10,14,8,18,12,20,10,16,22,14,8,12,18,10];
  heights.forEach((h,i) => {
    const b = document.createElement('div');
    b.className = 'viz-bar';
    b.style.cssText = `height:${h}px;animation-delay:${i*0.12}s;animation-duration:${0.4+Math.random()*0.4}s`;
    c.appendChild(b);
  });
}

function switchTab(id) {
  document.querySelectorAll('.tab').forEach((t,i) => {
    const ids = ['consulta','armonia','mixing','base'];
    t.classList.toggle('active', ids[i]===id);
  });
  document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
  document.getElementById('tab-'+id).classList.add('active');
  if(id==='armonia') buildChords();
  if(id==='base') buildKB();
}

function updateUI() {
  const g = document.getElementById('genero').value;
  if(KB.genreParams[g]) {
    const p = KB.genreParams[g];
    const bpm = Math.round((p.bpmMin+p.bpmMax)/2);
    document.getElementById('bpmSlider').value = bpm;
    document.getElementById('bpmLabel').textContent = bpm;
  }
}

function runInference() {
  const genero = document.getElementById('genero').value;
  const mood   = document.getElementById('mood').value;
  const nivel  = document.getElementById('nivel').value;
  const bpm    = parseInt(document.getElementById('bpmSlider').value);

  if(!genero || !mood) { alert('Selecciona género y mood para ejecutar el sistema.'); return; }

  const gp = KB.genreParams[genero];
  const mp = KB.moodMap[mood];
  const bpmOk = bpm >= gp.bpmMin && bpm <= gp.bpmMax;

  const log = [];
  const facts = {};

  log.push(`<span class="info">INICIO INFERENCIA ENCADENADA HACIA ADELANTE (DATOS MYSQL)</span>`);
  log.push(`<span class="val">→ Hecho inicial: género=${gp.nombre}, mood=${mp.nombre}, BPM=${bpm}</span>`);

  facts.tonalidad = mp.scale === gp.key ? mp.scale : gp.key;
  log.push(`<span class="ok">✓ REGLA R1</span> tonalidad → <span class="val">${facts.tonalidad}</span>`);

  facts.bpmStatus = bpmOk ? 'óptimo' : (bpm < gp.bpmMin ? 'muy lento' : 'muy rápido');
  log.push(`<span class="${bpmOk?'ok':'warn'}">${bpmOk?'✓':'⚠'} REGLA R2</span> BPM ${bpm} → <span class="val">${facts.bpmStatus}</span>`);

  facts.reverb = gp.revWet + (mood==='melancolico'?10:mood==='euforico'?-5:0);
  log.push(`<span class="ok">✓ REGLA R3</span> reverb wet → <span class="val">${facts.reverb}%</span>`);

  facts.compRatio = gp.compRatio + (mood==='energetico'?2:mood==='relajado'?-1:0);
  log.push(`<span class="ok">✓ REGLA R4</span> comp ratio → <span class="val">${facts.compRatio}:1</span>`);

  facts.escala = mp.modes[0] || mp.scale;
  log.push(`<span class="ok">✓ REGLA R5</span> escala óptima → <span class="val">${facts.escala}</span>`);
  log.push(`<span class="info">INFERENCIA COMPLETADA — 5 reglas disparadas</span>`);

  const rows = [
    ['Género detectado', gp.nombre.toUpperCase(), 'cyan'],
    ['Mood / Feel', mp.nombre.toUpperCase(), 'cyan'],
    ['BPM óptimo', `${gp.bpmMin}–${gp.bpmMax} BPM (actual: ${bpm} → ${facts.bpmStatus})`, bpmOk?'green':'amber'],
    ['Tonalidad recomendada', facts.tonalidad.toUpperCase(), 'purple'],
    ['Escala / modo', facts.escala.toUpperCase(), 'purple'],
    ['Reverb wet', `${facts.reverb}%`, 'amber'],
    ['Compresión ratio', `${facts.compRatio}:1`, 'amber'],
    ['Sub-bass tipo', gp.sub.toUpperCase(), 'cyan'],
    ['Attack comp.', `${gp.attack}ms`, 'amber'],
    ['Acordes sugeridos', mp.chords, 'green'],
  ];

  document.getElementById('resultRows').innerHTML = rows.map(([k,v,c]) =>
    `<div class="result-row"><span class="result-key">${k}</span><span class="tag ${c}">${v}</span></div>`
  ).join('');
  document.getElementById('logArea').innerHTML = log.map(l=>`<div class="log-line">${l}</div>`).join('');

  const recs = generateRecs(gp.nombre, mood, nivel, bpm, gp, mp, facts, bpmOk);
  document.getElementById('recCount').textContent = recs.length;
  document.getElementById('recsList').innerHTML = recs.map((r,i)=>
    `<div class="rec-item"><div class="rec-num">0${i+1}</div><div class="rec-text">${r}</div></div>`
  ).join('');

  const plugins = generatePlugins(genero, mood, gp);
  document.getElementById('pluginsList').innerHTML = plugins.map(p=>
    `<div class="plugin-row"><div class="plugin-icon">${p.icon}</div><div><div class="plugin-name">${p.name}</div><div class="plugin-type">${p.type}</div></div><div class="tag ${p.color}" style="margin-left:auto">${p.tag}</div></div>`
  ).join('');

  document.getElementById('resultBlock').classList.add('show');
  document.getElementById('recsBlock').classList.add('show');
  document.getElementById('pluginsBlock').classList.add('show');
}

function generateRecs(g, m, nivel, bpm, gp, mp, facts, bpmOk) {
  const recs = [];
  if(!bpmOk) recs.push(`<strong>Ajusta el BPM</strong> a ${gp.bpmMin}–${gp.bpmMax} BPM para ${g}. Tu valor actual (${bpm}) ${bpm<gp.bpmMin?'es demasiado lento':'es demasiado rápido'} para el género.`);
  recs.push(`<strong>Escala ${facts.escala.toUpperCase()}</strong>: usa esta escala como base melódica. ${m==='melancolico'?'Los grados b3 y b7 aportarán el carácter melancólico buscado.':m==='euforico'?'El modo lídio suma brillo y euforia con su #4.':'Equilibra tensión y resolución entre los grados modales.'}`);
  recs.push(`<strong>Acordes recomendados</strong>: ${mp.chords}. Construye la progresión priorizando movimiento de bajo claro y resoluciones que soporten el mood.`);
  recs.push(`<strong>Sub-bass tipo ${gp.sub}</strong>: el género exige este tipo de bajo para la sensación física correcta. ${gp.sub==='808'?'Afina el 808 a la nota raíz de cada acorde y controla el portamento.':gp.sub==='sine'?'Usa una onda sine pura para claridad en sistemas grandes.':'Capas de sub para riqueza armónica.'}`);
  recs.push(`<strong>Reverb ${facts.reverb}% wet</strong> en elementos atmosféricos. ${facts.reverb>40?'El espacio grande refuerza el carácter expansivo del mood.':'Mantén los golpes secos para que el groove respire.'}`);
  recs.push(`<strong>Compresión ${facts.compRatio}:1</strong> en el bus de percusión. ${facts.compRatio>5?'Ratio alto para pegamento y cohesión agresiva.':'Ratio suave para preservar dinámica y naturalidad.'}`);
  if(nivel==='principiante') recs.push(`<strong>Punto de partida (nivel principiante)</strong>: comienza con una progresión de 4 acordes (I–V–vi–IV o i–VII–VI–VII), un patrón de drum de 4 tiempos, y añade complejidad gradualmente.`);
  if(nivel==='avanzado') recs.push(`<strong>Técnica avanzada</strong>: explora el reharmonization de la progresión sustituyendo el V grado por su tritone substitution (bII7). Agrega tensiones de 9ª, 11ª y 13ª a los acordes.`);
  recs.push(`<strong>Paleta sonora</strong>: ${mp.paleta}. Elige samples y sintetizadores cuyo carácter tímbrico refuerce visualmente el mood antes de procesar.`);
  return recs;
}

function generatePlugins(g, m, gp) {
  const base = [
    { icon:'🎚', name:'Compresor de canal', type:`Ratio ${gp.compRatio}:1 · Attack ${gp.attack}ms · Release ${gp.release}ms`, tag:'DINÁM.', color:'purple' },
    { icon:'🎛', name:'Ecualizador paramétrico', type:'HP filter + puntos de moldeado tonal', tag:'EQ', color:'cyan' },
    { icon:'🌊', name:`Reverb — ${gp.revWet}% wet`, type:m==='ambient'?'Hall grande / infinita':m==='lofi'?'Room pequeña / spring':'Plate / Room', tag:'ESPACIO', color:'amber' },
  ];
  if(gp.sub==='808') base.push({ icon:'🔊', name:'Distorsión armónica (808)', type:'Genera armónicos para escuchar sub en monitores pequeños', tag:'COLOR', color:'green' });
  if(g==='lofi') base.push({ icon:'📼', name:'Saturación de cinta', type:'Calidez analógica + vinyl crackle plugin', tag:'LO-FI', color:'amber' });
  if(g==='hiphop'||g==='reggaeton') base.push({ icon:'⚡', name:'Sidechain Compressor', type:'Kick sidechain al 808/bass · Pumping controlado', tag:'PUMP', color:'red' });
  base.push({ icon:'🎯', name:'Limitador de master bus', type:'Ceiling -0.3dBFS · True Peak limiting', tag:'MASTER', color:'purple' });
  return base;
}

function buildChords() {
  const root = document.getElementById('rootNote').value;
  const scale = document.getElementById('scaleType').value;
  const intervals = KB.scales[scale] || KB.scales.mayor;
  const rootIdx = KB.noteNames.indexOf(root);
  const notes = intervals.map(i => KB.noteNames[(rootIdx+i)%12]);

  document.getElementById('scaleNotes').innerHTML = notes.map(n=> `<div class="chord-pill">${n}</div>`).join('');

  const quals = KB.chordQualities[scale] || KB.chordQualities.mayor;
  document.getElementById('chordGrid').innerHTML = notes.slice(0,quals.length).map((n,i)=>
    `<div class="chord-pill" onclick="this.classList.toggle('active')">${n}<br><span style="font-size:9px;color:var(--text3)">${quals[i]}</span></div>`
  ).join('');

  const info = {
    mayor:'Escala brillante y estable. Ideal para emociones positivas.',
    menor:'Escala oscura y emocional. Fundamental en música pop, hip-hop.',
    dorico:'Menor con el 6to grado alzado. Suena antiguo pero con brillo.',
    frigio:'Carácter andaluz/español. Base del metal extremo y la música flamenca.',
    lidio:'Mayor con el 4to grado alzado (#4). Crea sensación etérea.',
    mixolidio:'Mayor con el 7mo grado bajado (b7). Sonido rockero y bluesy.',
  };

  document.getElementById('harmonyAnalysis').innerHTML = `
    <p style="font-size:10px;color:var(--text3);letter-spacing:1px;margin-bottom:8px">ANÁLISIS: ${scale.toUpperCase()}</p>
    <p style="font-size:12px;color:var(--text2);line-height:1.8">${info[scale]||'Modo con carácter modal único.'}</p>
    <div style="margin-top:12px;padding-top:12px;border-top:1px solid var(--border2)">
      <p style="font-size:10px;color:var(--text3);margin-bottom:6px">NOTAS: ${notes.join(' · ')}</p>
      <p style="font-size:10px;color:var(--text3)">SEMITONOS: ${intervals.join('-')}</p>
    </div>`;

  const progs = KB.progressions[scale] || KB.progressions.mayor;
  document.getElementById('progressions').innerHTML = progs.map(([prog,desc])=>
    `<div style="padding:8px 0;border-bottom:1px solid var(--border2)">
      <div style="font-size:13px;color:var(--purple-glow);font-weight:600;margin-bottom:2px">${prog}</div>
      <div style="font-size:11px;color:var(--text3)">${desc}</div>
    </div>`
  ).join('');
}

function updateMixing() {
  const inst = document.getElementById('instrumento').value;
  const prob = document.getElementById('problema').value;
  if(!inst || !prob) return;

  const chain = KB.mixChains[inst] || [];
  const probData = KB.mixProblems[prob] || {};

  document.getElementById('mixResult').style.display = 'block';
  document.getElementById('chainList').innerHTML = chain.map((c,i)=>
    `<div class="plugin-row" style="margin-bottom:5px">
      <div style="font-size:11px;color:var(--purple-glow);min-width:20px;font-weight:700">${i+1}</div>
      <div style="font-size:12px;color:var(--text1)">${c}</div>
    </div>` + (i<chain.length-1?`<div class="chain-arrow">↓</div>`:'')
  ).join('');

  document.getElementById('eqParams').innerHTML = (probData.params||[]).map(([k,v])=>
    `<div class="result-row"><span class="result-key">${k}</span><span class="tag amber">${v}</span></div>`
  ).join('');

  document.getElementById('mixExplain').textContent = probData.tips || 'Aplica la cadena de señal recomendada.';
}

function buildKB() {
  document.getElementById('kbTable').querySelector('tbody').innerHTML = KB.rules.map(r=>
    `<tr><td>${r.cond}</td><td>${r.cons}</td><td><div class="confidence-bar"><div class="confidence-fill" style="width:${r.conf}%"></div></div><span style="font-size:10px;color:var(--text3)">${r.conf}%</span></td></tr>`
  ).join('');

  document.getElementById('intervalTable').innerHTML = KB.intervals.map(([n,s,q])=>
    `<tr><td>${n}</td><td style="color:var(--amber)">${s}</td><td>${q}</td></tr>`
  ).join('');

  document.getElementById('freqTable').innerHTML = KB.freqs.map(([r,hz,f])=>
    `<tr><td>${r}</td><td style="color:var(--amber)">${hz}</td><td>${f}</td></tr>`
  ).join('');
}

initViz();
buildChords();
buildKB();
runInference(); 
</script>
</body>
</html>