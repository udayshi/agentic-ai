<?php

require_once __DIR__ . '/../autoload.php';

use App\Db\UserRepository;
use App\Tooling\ToolRegistry;
use App\Tooling\ToolValidator;
use App\Tools;

$registry = new ToolRegistry();
$validator = new ToolValidator($registry->schema());

$tests = [];

function test(string $name, callable $fn): void
{
    global $tests;
    $tests[] = ['name' => $name, 'fn' => $fn];
}

function assert_equals($expected, $actual, string $message = ''): void
{
    if ($expected !== $actual) {
        $prefix = $message !== '' ? $message . ' ' : '';
        throw new Exception($prefix . 'Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
}

function assert_true($value, string $message = ''): void
{
    if ($value !== true) {
        $prefix = $message !== '' ? $message . ' ' : '';
        throw new Exception($prefix . 'Expected true, got ' . var_export($value, true));
    }
}

function assert_throws(callable $fn, string $message = ''): void
{
    try {
        $fn();
    } catch (Throwable $e) {
        return;
    }

    $prefix = $message !== '' ? $message . ' ' : '';
    throw new Exception($prefix . 'Expected exception to be thrown.');
}

function assert_array_has_keys(array $keys, array $array, string $message = ''): void
{
    foreach ($keys as $key) {
        if (!array_key_exists($key, $array)) {
            $prefix = $message !== '' ? $message . ' ' : '';
            throw new Exception($prefix . 'Missing key: ' . $key);
        }
    }
}

test('custom_greeting returns expected message', function () {
    $result = Tools::customGreeting(['name' => 'Uday']);
    assert_equals('Hello, Uday!', $result);
});

test('fetch_weather returns expected payload', function () {
    $result = Tools::fetchWeather(['city' => 'Kathmandu']);
    assert_array_has_keys(['city', 'country', 'temp_c', 'condition', 'humidity'], $result);
    assert_equals('Kathmandu', $result['city']);
});

test('validate_args rejects missing input', function () {
    global $validator;
    assert_throws(function () {
        $validator->validate('custom_greeting', []);
    });
});

test('validate_args passes valid input', function () {
    global $validator;
    $result = $validator->validate('custom_greeting', ['name' => 'Uday']);
    assert_equals(['name' => 'Uday'], $result);
});

test('database user lifecycle', function () {
    $db_path = __DIR__ . '/agentic_test.db';
    if (file_exists($db_path)) {
        unlink($db_path);
    }

    putenv('AGENTIC_DB_PATH=' . $db_path);

    $create_message = UserRepository::customUser(['name' => 'Ada', 'email' => 'ada@example.com']);
    assert_true(strpos($create_message, 'Ada') !== false, 'Create message includes name.');

    $users = UserRepository::listUser();
    assert_true(count($users) === 1, 'List returns one user.');
    assert_equals('Ada', $users[0]['name']);

    $delete_result = UserRepository::deleteUser(['name' => 'Ada']);
    assert_equals(1, $delete_result['deleted']);
});

$failures = 0;
foreach ($tests as $case) {
    try {
        $case['fn']();
        echo 'PASS: ' . $case['name'] . "\n";
    } catch (Throwable $e) {
        $failures++;
        echo 'FAIL: ' . $case['name'] . "\n";
        echo '  ' . $e->getMessage() . "\n";
    }
}

if ($failures > 0) {
    exit(1);
}

exit(0);
