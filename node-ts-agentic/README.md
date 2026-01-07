# node-ts-agentic

A small TypeScript Node CLI that routes user prompts to local tools via an Ollama model and uses SQLite for a simple user store.

## What it does

- Prompts in a REPL and asks a local Ollama model to choose a tool and arguments.
- Implements a few example tools (greeting, stubbed weather) plus SQLite-backed user actions.
- Includes tests for the tool and API utility helpers.

## Requirements

- Node.js (ESM)
- Ollama running locally with the `llama3:8b` model available
- SQLite (via the `sqlite3` Node module)

## Setup

```bash
npm install
```

## Run

```bash
npm run dev
```

This starts the CLI REPL. Type prompts like:

- `Greet Uday`
- `What is the weather in London?`
- `Add user Uday having email uday@uday.com.np`
- `List users`
- `Delete user named Uday`

To exit: `exit` or `quit`.

## Scripts

- `npm run dev` - Run the CLI with tsx.
- `npm run dev:tsnode` - Run the CLI with ts-node + ESM loader.
- `npm run build` - Compile TypeScript to `dist/`.
- `npm start` - Run the compiled app from `dist/app.js`.
- `npm test` - Run tests with Node's test runner via tsx.

## Project structure

- `src/app.ts` - CLI loop, tool selection via Ollama, and argument validation.
- `src/tools.ts` - Example tools (greeting + stubbed weather).
- `src/db/db.ts` - SQLite connection and helpers.
- `src/db/dbaicall.ts` - User CRUD helpers used by tools.
- `src/utils_api.ts` - Fetch helper used in tests.
- `tests/` - Basic unit tests.

## Database

The app creates/uses a SQLite database file named `agentic.db` in the current working directory. If not found, it tries the parent directory. The `users` table is created automatically on first use.

## Notes

- The weather tool is currently a stub and returns static values.
- Ollama must be reachable at `http://localhost:11434`.
