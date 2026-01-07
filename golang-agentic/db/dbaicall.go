package db

type User struct {
	ID    int    `json:"id"`
	Name  string `json:"name"`
	Email string `json:"email"`
}

func CustomUser(name string, email string) (string, error) {
	conn, err := getConnection()
	if err != nil {
		return "", err
	}
	defer conn.Close()

	stmt, err := conn.Prepare("INSERT INTO users (name, email) VALUES (?, ?)")
	if err != nil {
		return "", err
	}
	defer stmt.Close()

	if _, err := stmt.Exec(name, email); err != nil {
		return "", err
	}

	return "User " + name + " with email " + email + "!", nil
}

func ListUser() ([]User, error) {
	conn, err := getConnection()
	if err != nil {
		return nil, err
	}
	defer conn.Close()

	rows, err := conn.Query("SELECT id, name, email FROM users")
	if err != nil {
		return nil, err
	}
	defer rows.Close()

	var users []User
	for rows.Next() {
		var user User
		if err := rows.Scan(&user.ID, &user.Name, &user.Email); err != nil {
			return nil, err
		}
		users = append(users, user)
	}
	if err := rows.Err(); err != nil {
		return nil, err
	}

	if users == nil {
		users = []User{}
	}

	return users, nil
}

func DeleteUser(name string) (map[string]any, error) {
	conn, err := getConnection()
	if err != nil {
		return nil, err
	}
	defer conn.Close()

	result, err := conn.Exec("DELETE FROM users WHERE name = ?", name)
	if err != nil {
		return nil, err
	}

	rows, err := result.RowsAffected()
	if err != nil {
		return nil, err
	}

	return map[string]any{
		"deleted": rows,
		"name":    name,
	}, nil
}
