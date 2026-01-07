import { all, getDb, run } from "./db.js";

export async function customUser(args: { name: string; email: string }): Promise<string> {
  const db = await getDb();
  await run(db, "INSERT INTO users (name, email) VALUES (?, ?)", [args.name, args.email]);
  return `User ${args.name} with email ${args.email}!`;
}

export async function listUser(): Promise<Array<{ id: number; name: string; email: string }>> {
  const db = await getDb();
  return all(db, "SELECT id, name, email FROM users");
}

export async function deleteUser(args: { name: string }): Promise<{ deleted: number; name: string }> {
  const db = await getDb();
  const result = await run(db, "DELETE FROM users WHERE name = ?", [args.name]);
  return {
    deleted: result?.changes ?? 0,
    name: args.name,
  };
}
