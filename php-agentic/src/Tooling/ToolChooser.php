<?php

declare(strict_types=1);

namespace App\Tooling;

use RuntimeException;

final class ToolChooser
{
    public function choose(string $prompt, array $tools): array
    {
        $system_prompt = "You are a helpful AI assistant that can use tools. Based on the user's prompt, you should choose a tool to use.\n" .
            "You have access to the following tools:\n\n" .
            json_encode($tools, JSON_PRETTY_PRINT) . "\n\n" .
            "Your response should be a JSON object with two keys:\n" .
            "- \"tool\": the name of the tool to use\n" .
            "- \"args\": a dictionary of arguments for the tool\n\n" .
            "For example:\n" .
            "- \"What is the weather in London?\" -> {\"tool\": \"fetch_weather\", \"args\": {\"city\": \"London\"}}\n" .
            "- \"Greet Uday\" -> {\"tool\": \"custom_greeting\", \"args\": {\"name\": \"Uday\"}}\n" .
            "- \"Add user Uday having email uday@uday.com.np\" ->  {\"tool\": \"customUser\", \"args\": {\"name\": \"Uday\",\"email\":\"uday@uday.com.np\"}}\n" .
            "- \"List users\" ->{\"tool\":\"listUser\", \"args\": {}}\n" .
            "- \"Delete user named Uday\" ->{\"tool\":\"deleteUser\", \"args\": {\"name\":\"Uday\"}}\n";

        $payload = [
            'model' => 'llama3:8b',
            'prompt' => $system_prompt . "\n\nUser prompt: {$prompt}\n\nYour JSON response:",
            'stream' => false,
            'format' => 'json',
        ];

        $ch = curl_init('http://localhost:11434/api/generate');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        $response_body = curl_exec($ch);

        if ($response_body === false) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new RuntimeException("Error connecting to Ollama: {$error}");
        }

        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status < 200 || $status >= 300) {
            throw new RuntimeException("Ollama returned HTTP {$status}");
        }

        $response_json = json_decode($response_body, true);
        if (!is_array($response_json) || !isset($response_json['response'])) {
            throw new RuntimeException('Unexpected Ollama response format.');
        }

        $tool_choice_data = json_decode($response_json['response'], true);
        if (!is_array($tool_choice_data)) {
            throw new RuntimeException('Tool response is not valid JSON.');
        }

        return $tool_choice_data;
    }
}
