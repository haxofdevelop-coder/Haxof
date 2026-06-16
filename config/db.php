<?php
// ============================================================
//  HAXOF GROUP — db.php
//  Conexión a MySQL con PDO
// ============================================================

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'haxof_db');
define('DB_USER', 'root');
define('DB_PASS', '1234');
define('DB_CHAR', 'utf8mb4');

function getDB(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHAR,
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => true,
                ]
            );
        } catch (PDOException $e) {
            error_log('DB Connection error: ' . $e->getMessage());
            http_response_code(500);
            die(json_encode(['success' => false, 'error' => 'Error de conexión: ' . $e->getMessage()]));
        }
    }

    return $pdo;
}