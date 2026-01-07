package main

import (
	"bufio"
	"bytes"
	"encoding/json"
	"errors"
	"fmt"
	"net/http"
	"os"
	"strings"

	"golang-agentic/db"
)

type ToolSchema map[string]ToolDescription

type ToolDescription struct {
	Description string `json:"description"`
}

type ToolChoice struct {
	Tool string         `json:"tool"`
	Args map[string]any `json:"args"`
}

type ToolHandler func(map[string]any) (any, error)

type ValidationSchema map[string][]string

func getToolChoice(prompt string, tools ToolSchema) (ToolChoice, error) {
	systemPrompt := "You are a helpful AI assistant that can use tools. Based on the user's prompt, you should choose a tool to use.\n" +
		"You have access to the following tools:\n\n" +
		mustJSON(tools) + "\n\n" +
		"Your response should be a JSON object with two keys:\n" +
		"- \"tool\": the name of the tool to use\n" +
		"- \"args\": a dictionary of arguments for the tool\n\n" +
		"For example:\n" +
		"- \"What is the weather in London?\" -> {\"tool\": \"fetch_weather\", \"args\": {\"city\": \"London\"}}\n" +
		"- \"Greet Uday\" -> {\"tool\": \"custom_greeting\", \"args\": {\"name\": \"Uday\"}}\n" +
		"- \"Add user Uday having email uday@uday.com.np\" ->  {\"tool\": \"customUser\", \"args\": {\"name\": \"Uday\",\"email\":\"uday@uday.com.np\"}}\n" +
		"- \"List users\" ->{\"tool\":\"listUser\", \"args\": {}}\n" +
		"- \"Delete user named Uday\" ->{\"tool\": \"deleteUser\", \"args\": {\"name\":\"Uday\"}}\n"

	payload := map[string]any{
		"model":  "llama3:8b",
		"prompt": fmt.Sprintf("%s\n\nUser prompt: %s\n\nYour JSON response:", systemPrompt, prompt),
		"stream": false,
		"format": "json",
	}

	body, err := json.Marshal(payload)
	if err != nil {
		return ToolChoice{}, err
	}

	resp, err := http.Post("http://localhost:11434/api/generate", "application/json", bytes.NewReader(body))
	if err != nil {
		return ToolChoice{}, fmt.Errorf("Error connecting to Ollama: %v", err)
	}
	defer resp.Body.Close()

	if resp.StatusCode < 200 || resp.StatusCode >= 300 {
		return ToolChoice{}, fmt.Errorf("Ollama returned HTTP %d", resp.StatusCode)
	}

	var responseEnvelope struct {
		Response string `json:"response"`
	}
	if err := json.NewDecoder(resp.Body).Decode(&responseEnvelope); err != nil {
		return ToolChoice{}, err
	}
	if responseEnvelope.Response == "" {
		return ToolChoice{}, errors.New("Unexpected Ollama response format.")
	}

	var toolChoice ToolChoice
	if err := json.Unmarshal([]byte(responseEnvelope.Response), &toolChoice); err != nil {
		return ToolChoice{}, errors.New("Tool response is not valid JSON.")
	}

	return toolChoice, nil
}

func validateArgs(toolName string, args map[string]any) (map[string]any, error) {
	schema := ValidationSchema{
		"custom_greeting": {"name"},
		"fetch_weather":   {"city"},
		"customUser":      {"name", "email"},
		"listUser":        {},
		"deleteUser":      {"name"},
	}

	required, ok := schema[toolName]
	if !ok {
		return args, nil
	}

	for _, key := range required {
		value, ok := args[key]
		strValue, isString := value.(string)
		if !ok || !isString || strValue == "" {
			return nil, fmt.Errorf("Missing or invalid argument: %s", key)
		}
	}

	return args, nil
}

func mustJSON(value any) string {
	payload, err := json.MarshalIndent(value, "", "  ")
	if err != nil {
		return "{}"
	}
	return string(payload)
}

func main() {
	tools := ToolSchema{
		"custom_greeting": {Description: "Generate a short, friendly greeting using the given name."},
		"fetch_weather":   {Description: "Provide current weather for the given city."},
		"customUser":      {Description: "Adds user and email in the database."},
		"listUser":        {Description: "List users from database"},
		"deleteUser":      {Description: "Delete users by name"},
	}

	toolFunctions := map[string]ToolHandler{
		"custom_greeting": func(args map[string]any) (any, error) {
			return customGreeting(args), nil
		},
		"fetch_weather": func(args map[string]any) (any, error) {
			return fetchWeather(args), nil
		},
		"customUser": func(args map[string]any) (any, error) {
			name, _ := args["name"].(string)
			email, _ := args["email"].(string)
			return db.CustomUser(name, email)
		},
		"listUser": func(_ map[string]any) (any, error) {
			return db.ListUser()
		},
		"deleteUser": func(args map[string]any) (any, error) {
			name, _ := args["name"].(string)
			return db.DeleteUser(name)
		},
	}

	scanner := bufio.NewScanner(os.Stdin)
	scanner.Buffer(make([]byte, 0, 64*1024), 1024*1024)

	for {
		fmt.Print("> ")
		if !scanner.Scan() {
			break
		}

		userInput := strings.TrimSpace(scanner.Text())
		if userInput == "" {
			continue
		}

		lower := strings.ToLower(userInput)
		if lower == "exit" || lower == "quit" {
			break
		}

		toolChoice, err := getToolChoice(userInput, tools)
		if err != nil {
			handleError(err)
			continue
		}

		toolName := toolChoice.Tool
		args := toolChoice.Args
		if args == nil {
			args = map[string]any{}
		}

		handler, ok := toolFunctions[toolName]
		if !ok {
			fmt.Printf("Error: Tool '%s' not found.\n", toolName)
			continue
		}

		validatedArgs, err := validateArgs(toolName, args)
		if err != nil {
			handleError(err)
			continue
		}

		result, err := handler(validatedArgs)
		if err != nil {
			handleError(err)
			continue
		}

		payload, err := json.MarshalIndent(result, "", "  ")
		if err != nil {
			fmt.Printf("An error occurred: %v\n", err)
			continue
		}
		fmt.Println(string(payload))
	}
}

func handleError(err error) {
	message := err.Error()
	if strings.HasPrefix(message, "Error connecting to Ollama") {
		fmt.Println(message)
		fmt.Println("Please make sure Ollama is running and the llama3:8b model is available.")
		return
	}
	if strings.HasPrefix(message, "Missing or invalid argument") {
		fmt.Printf("Error validating tool arguments: %s\n", message)
		return
	}
	fmt.Printf("An error occurred: %s\n", message)
}
