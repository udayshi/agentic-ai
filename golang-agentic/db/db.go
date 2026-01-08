package db

import (
	"database/sql"
	"fmt"
	"os"
	"path/filepath"

	_ "modernc.org/sqlite"
)

func getDBPath() string {
	cwd, err := os.Getwd()
	if err == nil {
		candidate := filepath.Join(cwd, "agentic.db")
		if _, err := os.Stat(candidate); err == nil {
			return candidate
		}
		return filepath.Join(cwd, "..", "agentic.db")
	}
	return "agentic.db"
}

func getConnection() (*sql.DB, error) {
	dbPath := getDBPath()
	dsn := fmt.Sprintf("file:%s", dbPath)
	db, err := sql.Open("sqlite", dsn)
	if err != nil {
		return nil, err
	}
	if err := initializeDB(db); err != nil {
		_ = db.Close()
		return nil, err
	}
	return db, nil
}

func initializeDB(db *sql.DB) error {
	_, err := db.Exec(
		"CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, email TEXT UNIQUE)",
	)
	return err
}
