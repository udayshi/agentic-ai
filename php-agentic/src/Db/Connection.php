<?php

declare(strict_types=1);

namespace App\Db;

use PDO;

final class Connection
{
    public static function get(): PDO
    {
        $env_path = getenv('AGENTIC_DB_PATH');
        $db_path = $env_path !== false && $env_path !== '' ? $env_path : __DIR__ . '/../../agentic.db';

        $pdo = new PDO('sqlite:' . $db_path, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        self::initialize($pdo);

        return $pdo;
    }

    private static function initialize(PDO $pdo): void
    {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS users (' .
            'id INTEGER PRIMARY KEY AUTOINCREMENT,' .
            'name TEXT NOT NULL,' .
            'email TEXT UNIQUE' .
            ')'
        );
    }
}
