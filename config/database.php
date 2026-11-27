<?php
// Conexão com o banco via PDO, usando as variáveis do .env.

require_once __DIR__ . '/env.php';
carregarEnv(__DIR__ . '/../.env');

function conectar(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        env('DB_HOST', 'localhost'),
        env('DB_NAME'),
        env('DB_CHARSET', 'utf8mb4')
    );

    try {
        $pdo = new PDO($dsn, env('DB_USER'), env('DB_PASS', ''), [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // usa prepared statements de verdade
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        exit('Erro ao conectar ao banco de dados.');
    }

    return $pdo;
}
