<?php

declare(strict_types=1);

namespace App\Db;

final class UserRepository
{
    public static function customUser(array $args): string
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('INSERT INTO users (name, email) VALUES (:name, :email)');
        $stmt->execute([
            ':name' => $args['name'],
            ':email' => $args['email'],
        ]);

        return 'User ' . $args['name'] . ' with email ' . $args['email'] . '!';
    }

    public static function listUser(array $args = []): array
    {
        $pdo = Connection::get();
        $stmt = $pdo->query('SELECT id, name, email FROM users');
        return $stmt->fetchAll();
    }

    public static function deleteUser(array $args): array
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('DELETE FROM users WHERE name = :name');
        $stmt->execute([':name' => $args['name']]);

        return [
            'deleted' => $stmt->rowCount(),
            'name' => $args['name'],
        ];
    }
}
