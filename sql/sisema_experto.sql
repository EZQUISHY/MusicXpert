CREATE DATABASE `sistema_experto` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sistema_experto`;

-- TABLA DE GÉNEROS MUSICALES
CREATE TABLE `generos` (
  `id_clave` varchar(20) PRIMARY KEY,
  `nombre_display` varchar(50) NOT NULL,
  `bpm_min` int NOT NULL,
  `bpm_max` int NOT NULL,
  `key_base` varchar(20) NOT NULL,
  `feel` varchar(50) NOT NULL,
  `sub_bass` varchar(20) NOT NULL,
  `comp_ratio` int NOT NULL,
  `rev_wet` int NOT NULL,
  `attack` int NOT NULL,
  `release_ms` int NOT NULL
);

INSERT INTO `generos` VALUES
('hiphop', 'Hip-Hop / Trap', 70, 100, 'menor', 'agresivo', '808', 8, 15, 5, 80),
('house', 'House / Tech-House', 120, 135, 'menor', 'energético', 'sine', 4, 25, 10, 50),
('lofi', 'Lo-Fi / Chillhop', 70, 90, 'mayor', 'nostálgico', 'tape', 3, 35, 30, 200),
('pop', 'Pop Electrónico', 100, 130, 'mayor', 'brillante', 'clean', 4, 20, 15, 100),
('dnb', 'Drum & Bass', 165, 180, 'menor', 'tenso', 'reese', 6, 18, 3, 40),
('ambient', 'Ambient / Cinematográfico', 60, 90, 'lidio', 'etéreo', 'pad', 2, 60, 100, 500),
('reggaeton', 'Reggaetón / Dembow', 90, 100, 'menor', 'sensual', '808', 6, 20, 8, 60),
('jazz', 'Jazz / Fusion', 80, 180, 'dorico', 'sofisticado', 'upright', 3, 30, 20, 150);

-- TABLA DE ESTADOS EMOCIONALES (MOODS)
CREATE TABLE `moods` (
  `id_clave` varchar(20) PRIMARY KEY,
  `nombre_display` varchar(50) NOT NULL,
  `scale_base` varchar(20) NOT NULL,
  `modos` varchar(50) NOT NULL,
  `chords` varchar(100) NOT NULL,
  `paleta` varchar(50) NOT NULL
);

INSERT INTO `moods` VALUES
('energetico', 'Energético / Agresivo', 'menor', 'frigio,locrio', 'mayores y menores con 7ths', 'oscura/saturada'),
('melancolico', 'Melancólico / Introspectivo', 'menor', 'dorico,eólico', 'sus2, add9, menor 9', 'desaturada/fría'),
('euforico', 'Eufórico / Festivo', 'mayor', 'lidio', 'mayor 7, mayor 9, add9', 'brillante/cálida'),
('relajado', 'Relajado / Chill', 'mayor', 'mixolidio', 'sus4, add9, 6ths', 'natural/neutra'),
('oscuro', 'Oscuro / Tenso', 'menor', 'frigio,locrio', 'dim, b5, min7b5', 'oscura/monocromática'),
('romantico', 'Romántico / Sensual', 'mayor', 'lidio', 'maj7, dim7, aug', 'cálida/suave');

-- TABLA DE REGLAS DE PRODUCCIÓN
CREATE TABLE `reglas` (
  `id` int AUTO_INCREMENT KEY,
  `condicion` varchar(100) NOT NULL,
  `consecuencia` varchar(200) NOT NULL,
  `certeza` int NOT NULL
);

INSERT INTO `reglas` (`condicion`, `consecuencia`, `certeza`) VALUES
('Género = Trap/Hip-Hop', 'BPM entre 70–100; 808 con sidechain heavy', 97),
('Mood = Melancólico', 'Usar escala menor o dórico; evitar acordes mayores brillantes', 92),
('BPM > 150', 'Kick seco, menos reverb; transitorios cortos', 88),
('Género = Ambient', 'Reverb >50% wet; ataques lentos; pad layers', 95),
('Escala = Frigio', 'Melodías andaluzas; tensión sin resolver; acordes II bVI', 85),
('Mood = Energético + Género = House', 'BPM 126–132; kick cuatro por compás; bassline sincopada', 93),
('Instrumento = Voz', 'De-esser en 6–9kHz; compresión 4:1; EQ high-pass <80Hz', 96),
('BPM < 90 + Mood = Relajado', 'Lo-Fi: saturación de cinta, vinyl crackle, chopped samples', 89),
('Problema = Exceso graves', 'High-pass filter; corte en 200Hz; sidechain al kick', 94);