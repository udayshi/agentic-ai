<?php

declare(strict_types=1);

namespace App\Db;

final class User
{
    public int $id;
    public string $name;
    public ?string $email;
}
