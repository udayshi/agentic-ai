import { createInterface } from "node:readline/promises";
import { customGreeting, fetchWeather } from "./tools.js";
import { customUser, deleteUser, listUser } from "./db/dbaicall.js";

type ToolSchema = Record<string, { description: string }>;

type ToolChoice = {
  tool: string;
  args?: Record<string, unknown>;
};

type ToolHandler = (args: Record<string, unknown>) => Promise<unknown> | unknown;

type ValidationSchema = Record<string, string[]>;

async function getToolChoice(prompt: string, tools: ToolSchema): Promise<ToolChoice> {
  const systemPrompt =
    "You are a helpful AI assistant that can use tools. Based on the user's prompt, you should choose a tool to use.\n" +
    "You have access to the following tools:\n\n" +
    JSON.stringify(tools, null, 2) +
    "\n\n" +
    "Your response should be a JSON object with two keys:\n" +
    "- \"tool\": the name of the tool to use\n" +
    "- \"args\": a dictionary of arguments for the tool\n\n" +
    "For example:\n" +
    "- \"What is the weather in London?\" -> {\"tool\": \"fetch_weather\", \"args\": {\"city\": \"London\"}}\n" +
    "- \"Greet Uday\" -> {\"tool\": \"custom_greeting\", \"args\": {\"name\": \"Uday\"}}\n" +
    "- \"Add user Uday having email uday@uday.com.np\" ->  {\"tool\": \"customUser\", \"args\": {\"name\": \"Uday\",\"email\":\"uday@uday.com.np\"}}\n" +
    "- \"List users\" ->{\"tool\":\"listUser\", \"args\": {}}\n" +
    "- \"Delete user named Uday\" ->{\"tool\": \"deleteUser\", \"args\": {\"name\":\"Uday\"}}\n";

  const payload = {
    model: "llama3:8b",
    prompt: `${systemPrompt}\n\nUser prompt: ${prompt}\n\nYour JSON response:`,
    stream: false,
    format: "json",
  };

  let response: Response;
  try {
    response = await fetch("http://localhost:11434/api/generate", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
    });
  } catch (err) {
    const message = err instanceof Error ? err.message : String(err);
    throw new Error(`Error connecting to Ollama: ${message}`);
  }

  if (!response.ok) {
    throw new Error(`Ollama returned HTTP ${response.status}`);
  }

  const responseJson = (await response.json()) as { response?: string };
  if (!responseJson || typeof responseJson.response !== "string") {
    throw new Error("Unexpected Ollama response format.");
  }

  let toolChoice: ToolChoice;
  try {
    toolChoice = JSON.parse(responseJson.response) as ToolChoice;
  } catch {
    throw new Error("Tool response is not valid JSON.");
  }

  return toolChoice;
}

function validateArgs(toolName: string, args: Record<string, unknown>): Record<string, unknown> {
  const schema: ValidationSchema = {
    custom_greeting: ["name"],
    fetch_weather: ["city"],
    customUser: ["name", "email"],
    listUser: [],
    deleteUser: ["name"],
  };

  if (!(toolName in schema)) {
    return args;
  }

  for (const key of schema[toolName]) {
    const value = args[key];
    if (typeof value !== "string" || value.length === 0) {
      throw new Error(`Missing or invalid argument: ${key}`);
    }
  }

  return args;
}

async function main(): Promise<void> {
  const tools: ToolSchema = {
    custom_greeting: {
      description: "Generate a short, friendly greeting using the given name.",
    },
    fetch_weather: {
      description: "Provide current weather for the given city.",
    },
    customUser: {
      description: "Adds user and email in the database.",
    },
    listUser: {
      description: "List users from database",
    },
    deleteUser: {
      description: "Delete users by name",
    },
  };

  const toolFunctions: Record<string, ToolHandler> = {
    custom_greeting: (args) => customGreeting(args as { name: string }),
    fetch_weather: (args) => fetchWeather(args as { city: string }),
    customUser: (args) => customUser(args as { name: string; email: string }),
    listUser: () => listUser(),
    deleteUser: (args) => deleteUser(args as { name: string }),
  };

  const rl = createInterface({ input: process.stdin, output: process.stdout });

  try {
    while (true) {
      let input: string;
      try {
        input = await rl.question("> ");
      } catch {
        break;
      }

      const userInput = input.trim();
      if (userInput.length === 0) {
        continue;
      }

      if (["exit", "quit"].includes(userInput.toLowerCase())) {
        break;
      }

      try {
        const toolChoice = await getToolChoice(userInput, tools);
        const toolName = toolChoice.tool;
        const args = (toolChoice.args ?? {}) as Record<string, unknown>;

        if (!(toolName in toolFunctions)) {
          console.log(`Error: Tool '${toolName}' not found.`);
          continue;
        }

        const validatedArgs = validateArgs(toolName, args);
        const result = await toolFunctions[toolName](validatedArgs);
        console.log(JSON.stringify(result, null, 2));
      } catch (err) {
        const message = err instanceof Error ? err.message : String(err);
        if (message.startsWith("Error connecting to Ollama")) {
          console.log(message);
          console.log("Please make sure Ollama is running and the llama3:8b model is available.");
        } else if (message.startsWith("Missing or invalid argument")) {
          console.log(`Error validating tool arguments: ${message}`);
        } else {
          console.log(`An error occurred: ${message}`);
        }
      }
    }
  } finally {
    rl.close();
  }
}

if (import.meta.url === `file://${process.argv[1]}`) {
  void main();
}
