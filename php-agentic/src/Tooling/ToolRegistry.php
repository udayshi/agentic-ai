<?php

declare(strict_types=1);

namespace App\Tooling;

use App\Db\UserRepository;
use App\Tools;

final class ToolRegistry
{
    private array $tools;
    private array $handlers;
    private array $schema;

    public function __construct()
    {
        $this->tools = [
            'custom_greeting' => [
                'description' => 'Generate a short, friendly greeting using the given name.',
            ],
            'fetch_weather' => [
                'description' => 'Provide current weather for the given city.',
            ],
            'customUser' => [
                'description' => 'Adds user and email in the database.',
            ],
            'listUser' => [
                'description' => 'List users from database',
            ],
            'deleteUser' => [
                'description' => 'Delete users by name',
            ],
        ];

        $this->handlers = [
            'custom_greeting' => [Tools::class, 'customGreeting'],
            'fetch_weather' => [Tools::class, 'fetchWeather'],
            'customUser' => [UserRepository::class, 'customUser'],
            'listUser' => [UserRepository::class, 'listUser'],
            'deleteUser' => [UserRepository::class, 'deleteUser'],
        ];

        $this->schema = [
            'custom_greeting' => ['name'],
            'fetch_weather' => ['city'],
            'customUser' => ['name', 'email'],
            'listUser' => [],
            'deleteUser' => ['name'],
        ];
    }

    public function tools(): array
    {
        return $this->tools;
    }

    public function schema(): array
    {
        return $this->schema;
    }

    public function handlerFor(string $tool_name): ?callable
    {
        return $this->handlers[$tool_name] ?? null;
    }
}
