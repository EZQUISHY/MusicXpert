<?php
namespace MusicXpert\config;

use PDO;
use PDOException;

class Conexion {
    public static function getConexion() {
        // Lee las variables del .env, o usa valores por defecto si falla
        $host = $_ENV['DB_HOST'] ?? 'localhost';
        $dbname = $_ENV['DB_NAME'] ?? 'sistema_experto';
        $username = $_ENV['DB_USER'] ?? 'root';
        $password = $_ENV['DB_PASS'] ?? '';

        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die("Error crítico de base de datos: " . $e->getMessage());
        }
    }
}