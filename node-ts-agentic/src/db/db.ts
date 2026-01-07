import fs from "node:fs";
import path from "node:path";
import sqlite3 from "sqlite3";

sqlite3.verbose();

const cwdDbPath = path.join(process.cwd(), "agentic.db");
const parentDbPath = path.join(process.cwd(), "..", "agentic.db");
const dbPath = fs.existsSync(cwdDbPath) ? cwdDbPath : parentDbPath;
let cachedDb: sqlite3.Database | null = null;

function openDb(): Promise<sqlite3.Database> {
  return new Promise((resolve, reject) => {
    const db = new sqlite3.Database(dbPath, (err) => {
      if (err) {
        reject(err);
        return;
      }
      resolve(db);
    });
  });
}

async function initializeDb(db: sqlite3.Database): Promise<void> {
  await run(
    db,
    "CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, email TEXT UNIQUE)"
  );
}

export async function getDb(): Promise<sqlite3.Database> {
  if (cachedDb) {
    return cachedDb;
  }

  cachedDb = await openDb();
  await initializeDb(cachedDb);
  return cachedDb;
}

export function run(
  db: sqlite3.Database,
  sql: string,
  params: Array<string | number | null> = []
): Promise<{ changes: number; lastID: number } | undefined> {
  return new Promise((resolve, reject) => {
    db.run(sql, params, function runCallback(err) {
      if (err) {
        reject(err);
        return;
      }
      resolve({ changes: this.changes, lastID: this.lastID });
    });
  });
}

export function all<T>(
  db: sqlite3.Database,
  sql: string,
  params: Array<string | number | null> = []
): Promise<T[]> {
  return new Promise((resolve, reject) => {
    db.all(sql, params, (err, rows) => {
      if (err) {
        reject(err);
        return;
      }
      resolve(rows as T[]);
    });
  });
}
