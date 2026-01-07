# PHP Agentic CLI

Minimal PHP CLI that routes natural-language prompts to tool handlers via
Ollama. Includes sample tools, argument validation, and a tiny SQLite-backed
user repository.

## Requirements

- PHP 8.0+ with `curl` and `pdo_sqlite` extensions enabled
- Ollama running locally with the `llama3:8b` model available

## Run

```bash
php app.php
```

Type prompts at the `>` prompt. Exit with `exit` or `quit`.

Example prompts:

- `Greet Uday`
- `What is the weather in London?`
- `Add user Uday having email uday@uday.com.np`
- `List users`
- `Delete user named Uday`

## Tools

Registered tool handlers live in `src/Tooling/ToolRegistry.php` and include:

- `custom_greeting` -> `App\Tools::customGreeting`
- `fetch_weather` -> `App\Tools::fetchWeather` (stubbed response)
- `customUser` -> `App\Db\UserRepository::customUser`
- `listUser` -> `App\Db\UserRepository::listUser`
- `deleteUser` -> `App\Db\UserRepository::deleteUser`

Argument validation is handled by `App\Tooling\ToolValidator` based on the
schema declared in the registry.

## Database

SQLite is used for user storage. By default it writes to `agentic.db` in the
project root. Override the location with:

```bash
export AGENTIC_DB_PATH=/path/to/agentic.db
```

The `users` table is created automatically on first access.

## Tests

```bash
php tests/run.php
```

Tests create a temporary SQLite file at `tests/agentic_test.db`.
