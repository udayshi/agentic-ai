<?php

declare(strict_types=1);

require_once __DIR__ . '/autoload.php';

use App\Console\Application;
use App\Tooling\ToolChooser;
use App\Tooling\ToolRegistry;
use App\Tooling\ToolValidator;

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $registry = new ToolRegistry();
    $validator = new ToolValidator($registry->schema());
    $chooser = new ToolChooser();
    $app = new Application($registry, $chooser, $validator);
    $app->run();
}
