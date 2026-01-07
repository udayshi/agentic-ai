<?php

declare(strict_types=1);

namespace App\Tooling;

use InvalidArgumentException;

final class ToolValidator
{
    private array $schema;

    public function __construct(array $schema)
    {
        $this->schema = $schema;
    }

    public function validate(string $tool_name, array $args): array
    {
        if (!array_key_exists($tool_name, $this->schema)) {
            return $args;
        }

        $required = $this->schema[$tool_name];
        foreach ($required as $key) {
            if (!array_key_exists($key, $args) || !is_string($args[$key]) || $args[$key] === '') {
                throw new InvalidArgumentException("Missing or invalid argument: {$key}");
            }
        }

        return $args;
    }
}
