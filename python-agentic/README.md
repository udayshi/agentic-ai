# Python Agentic CLI

Local CLI assistant that uses Ollama to pick a tool based on your prompt and executes it. It ships with greeting, mock weather, and SQLite-backed user tools.

## Features
- Tool selection via Ollama (`llama3:8b`) using structured JSON responses
- Built-in tools: greeting, mock weather, add/list/delete users
- SQLite user store through SQLAlchemy
- Unit tests for tools and the app control flow

## Prerequisites
- Python 3.13+ (see `pyproject.toml`)
- Ollama running locally with `llama3:8b` at `http://localhost:11434`
- SQLAlchemy installed for DB tools

## Quickstart
```bash
python -m venv .venv
source .venv/bin/activate
pip install -e . sqlalchemy
```

Initialize the database tables:
```bash
python -c "from db.db import Base, engine; import db.models; Base.metadata.create_all(bind=engine)"
```

Run the CLI:
```bash
python app.py
```
If you use `uv`, you can also run:
```bash
uv run python app.py
```

## Usage
Example prompts:
- `Greet Uday`
- `What is the weather in London?`
- `Add user Uday having email uday@uday.com.np`
- `List users`
- `Delete user named Uday`

Type `exit` or `quit` to leave.

## How it works
1. `app.py` builds a tool catalog and sends it to Ollama with your prompt.
2. Ollama responds with a JSON payload: `{"tool": "...", "args": {...}}`.
3. The CLI validates args with Pydantic and runs the selected function.
4. Results are printed as JSON.

## Tools
- `custom_greeting`: returns a short greeting for a name.
- `fetch_weather`: mock weather response for a city.
- `customUser`: inserts a user into SQLite.
- `listUser`: lists all users.
- `deleteUser`: deletes users by name.

## Database
- SQLite file: `agentic.db` in the project root (`sqlite:///agentic.db`).
- Tables are not created automatically. Use the initialization command in Quickstart.
- Schema lives in `db/models.py`.

## Project layout
- `app.py`: CLI entry point and tool selection loop
- `tools.py`: greeting + weather tools
- `db/db.py`: SQLAlchemy engine/session
- `db/models.py`: user model + Pydantic tool args
- `db/dbaicall.py`: DB tool implementations
- `utils_api.py`: helper that fetches JSONPlaceholder posts (unused by default)
- `tests/`: unit tests

## Tests
```bash
uv run python -m unittest
```

## Troubleshooting
- `Error connecting to Ollama`: ensure Ollama is running and `llama3:8b` is pulled.
- Weather responses are mocked; swap in a real API in `tools.py` if needed.
