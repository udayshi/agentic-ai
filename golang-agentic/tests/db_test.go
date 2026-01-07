package tests

import (
	"os"
	"path/filepath"
	"testing"

	"golang-agentic/db"
)

func withTempCWD(t *testing.T) string {
	t.Helper()

	dir := t.TempDir()
	dbPath := filepath.Join(dir, "agentic.db")
	if err := os.WriteFile(dbPath, []byte{}, 0600); err != nil {
		t.Fatalf("write temp db file: %v", err)
	}

	previous, err := os.Getwd()
	if err != nil {
		t.Fatalf("get cwd: %v", err)
	}
	if err := os.Chdir(dir); err != nil {
		t.Fatalf("chdir: %v", err)
	}
	t.Cleanup(func() {
		_ = os.Chdir(previous)
	})

	return dir
}

func TestCustomUserListDelete(t *testing.T) {
	withTempCWD(t)

	message, err := db.CustomUser("Uday", "uday@example.com")
	if err != nil {
		t.Fatalf("CustomUser error: %v", err)
	}
	expected := "User Uday with email uday@example.com!"
	if message != expected {
		t.Fatalf("CustomUser message = %q, want %q", message, expected)
	}

	users, err := db.ListUser()
	if err != nil {
		t.Fatalf("ListUser error: %v", err)
	}
	if len(users) != 1 {
		t.Fatalf("ListUser len = %d, want 1", len(users))
	}
	if users[0].Name != "Uday" || users[0].Email != "uday@example.com" {
		t.Fatalf("ListUser data = %+v", users[0])
	}

	result, err := db.DeleteUser("Uday")
	if err != nil {
		t.Fatalf("DeleteUser error: %v", err)
	}
	if result["deleted"] != int64(1) || result["name"] != "Uday" {
		t.Fatalf("DeleteUser result = %+v", result)
	}

	users, err = db.ListUser()
	if err != nil {
		t.Fatalf("ListUser error after delete: %v", err)
	}
	if len(users) != 0 {
		t.Fatalf("ListUser len after delete = %d, want 0", len(users))
	}
}

func TestCustomUserDuplicateEmail(t *testing.T) {
	withTempCWD(t)

	if _, err := db.CustomUser("Alice", "alice@example.com"); err != nil {
		t.Fatalf("CustomUser error: %v", err)
	}
	if _, err := db.CustomUser("Bob", "alice@example.com"); err == nil {
		t.Fatalf("expected duplicate email error")
	}
}

func TestListUserEmpty(t *testing.T) {
	withTempCWD(t)

	users, err := db.ListUser()
	if err != nil {
		t.Fatalf("ListUser error: %v", err)
	}
	if users == nil {
		t.Fatalf("ListUser returned nil slice")
	}
	if len(users) != 0 {
		t.Fatalf("ListUser len = %d, want 0", len(users))
	}
}
