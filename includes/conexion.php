<?php
declare(strict_types=1);

require_once __DIR__ . '/entorno.php';

function env_o(string $clave, string $porDefecto): string
{
    $valor = getenv($clave);
    return ($valor === false || $valor === '') ? $porDefecto : $valor;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = env_o('DB_DSN', sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        env_o('DB_HOST', '127.0.0.1'),
        env_o('DB_PORT', '3306'),
        env_o('DB_NAME', 'sigsm')
    ));

    try {
        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        if (env_o('DB_SSL', '0') === '1') {
            $opciones[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            $opciones[PDO::MYSQL_ATTR_SSL_CA] = env_o('DB_SSL_CA', '/etc/ssl/certs/ca-certificates.crt');
        }
        $pdo = new PDO($dsn, env_o('DB_USER', 'root'), env_o('DB_PASS', ''), $opciones);
    } catch (PDOException $e) {

        error_log('[sigsm] No se pudo conectar a la base: ' . $e->getMessage());
        http_response_code(500);
        exit('No se pudo conectar a la base de datos. Verifique que MySQL esté iniciado y que la base "sigsm" esté importada.');
    }
    return $pdo;
}
