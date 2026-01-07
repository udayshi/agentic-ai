import json
import requests
from pydantic import BaseModel, ValidationError
from tools import custom_greeting, fetch_weather, CustomGreetingArgs, FetchWeatherArgs
from typing import Dict, Any
from db.models import CustomUserArgs, DeleteUserArgs, EmptyArgs
from db.dbaicall import customUser, deleteUser, listUser


class ToolChoice(BaseModel):
    tool: str
    args: Dict[str, Any]

def get_tool_choice(prompt: str, tools: dict) -> ToolChoice:
    """
    Uses an Ollama model to choose the right tool based on a user prompt.
    """
    system_prompt = f"""
You are a helpful AI assistant that can use tools. Based on the user's prompt, you should choose a tool to use.
You have access to the following tools:

{json.dumps(tools, indent=2)}

Your response should be a JSON object with two keys:
- "tool": the name of the tool to use
- "args": a dictionary of arguments for the tool

For example:
- "What is the weather in London?" -> {{"tool": "fetch_weather", "args": {{"city": "London"}}}}
- "Greet Uday" -> {{"tool": "custom_greeting", "args": {{"name": "Uday"}}}}
- "Add user Uday having email uday@uday.com.np" ->  {{"tool": "customUser", "args": {{"name": "Uday","email":"uday@uday.com.np"}}}}
- "List users ->{{"tool":"listUser", "args": {{}}}}
- "Delete user named Uday ->{{"tool":"deleteUser", "args": {{"name":"Uday"}}}}
"""

    response = requests.post(
        "http://localhost:11434/api/generate",
        json={
            "model": "llama3:8b",
            "prompt": f"{system_prompt}\n\nUser prompt: {prompt}\n\nYour JSON response:",
            "stream": False,
            "format": "json"
        }
    )
    response.raise_for_status()
    # The actual response is a JSON string inside the 'response' key
    print(response.json()['response'])
    tool_choice_data = json.loads(response.json()['response'])
    return ToolChoice(**tool_choice_data)


def main():
    """Main function for the AI assistant."""
    tools = {
        "custom_greeting": {
            "description": "Generate a short, friendly greeting using the given name."
        },
        "fetch_weather": {
            "description": "Provide current weather for the given city."
        },
         "customUser": {
            "description": "Adds user and email in the database."
        },
        "listUser":{
            "description":"List users from database"
        },
        "deleteUser":{
            "description":"Delete users by name"
        },
     
    }
    tool_functions = {
        "custom_greeting": custom_greeting,
        "fetch_weather": fetch_weather,
        "customUser":customUser,
        "listUser":listUser,
        "deleteUser":deleteUser
    }
    tool_args_models = {
        "custom_greeting": CustomGreetingArgs,
        "fetch_weather": FetchWeatherArgs,
        "customUser":CustomUserArgs,
        "listUser":EmptyArgs,
        "deleteUser":DeleteUserArgs,
       
       
    }

    while True:
        try:
            user_input = input("> ")
            if user_input.lower() in ["exit", "quit"]:
                break

            try:
                tool_choice = get_tool_choice(user_input, tools)
                tool_name = tool_choice.tool
                args_data = tool_choice.args
              
                if tool_name in tool_functions:
                    # Validate arguments
                  
                    args_model = tool_args_models[tool_name](**args_data)
                    result = tool_functions[tool_name](args_model)
                    print(json.dumps(result, indent=2))
                else:
                    print(f"Error: Tool '{tool_name}' not found.")

            except requests.exceptions.RequestException as e:
                print(f"Error connecting to Ollama: {e}")
                print("Please make sure Ollama is running and the llama3:8b model is available.")
            except ValidationError as e:
                print(f"Error validating tool arguments: {e}")
            except Exception as e:
                print(f"An error occurred: {e}")

        except KeyboardInterrupt:
            break

if __name__ == "__main__":
    main()
