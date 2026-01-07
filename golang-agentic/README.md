# golang-agentic

CLI demo that uses an LLM (via Ollama) to choose and execute local tools. It includes a small SQLite-backed user store and a couple of simple example tools.

## Features
- Tool selection from natural-language prompts using Ollama (`llama3:8b`).
- Built-in tools: greeting, mock weather, and SQLite user CRUD.
- Local SQLite database stored as `agentic.db`.

## Requirements
- Go 1.20+ (module uses `modernc.org/sqlite`)
- Ollama running locally with the `llama3:8b` model available

## Run
```bash
go run .
```

Example prompts:
```text
Greet Uday
Add user Uday having email uday@uday.com.np
List users
Delete user named Uday
```

Type `exit` or `quit` to stop.

## Database behavior
- The SQLite file is named `agentic.db`.
- The app looks for `agentic.db` in the current directory, otherwise it uses the parent directory.

## Tests
```bash
go test ./...
```

## Notes
- Weather data is mocked in code (`fetch_weather` returns fixed values).
- If you see an Ollama connection error, ensure Ollama is running and the model is pulled:
  ```bash
  ollama pull llama3:8b
  ```
