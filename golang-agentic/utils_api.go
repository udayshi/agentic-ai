package main

import (
	"encoding/json"
	"fmt"
	"net/http"
)

func getData() ([]any, error) {
	resp, err := http.Get("https://jsonplaceholder.typicode.com/posts")
	if err != nil {
		return nil, fmt.Errorf("Error fetching data: %w", err)
	}
	defer resp.Body.Close()

	if resp.StatusCode < 200 || resp.StatusCode >= 300 {
		return nil, fmt.Errorf("JSONPlaceholder returned HTTP %d", resp.StatusCode)
	}

	var data []any
	decoder := json.NewDecoder(resp.Body)
	if err := decoder.Decode(&data); err != nil {
		return nil, fmt.Errorf("Invalid JSON response.")
	}

	return data, nil
}
