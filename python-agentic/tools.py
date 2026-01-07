from pydantic import BaseModel
import requests

class CustomGreetingArgs(BaseModel):
    name: str

class FetchWeatherArgs(BaseModel):
    city: str

def custom_greeting(args: CustomGreetingArgs) -> str:
    """Generate a short, friendly greeting using the given name."""
    return f"Hello, {args.name}!"

def fetch_weather(args: FetchWeatherArgs) -> dict:
    """Provide current weather for the given city."""
    print(args)
    # This is a mock implementation.
    # In a real-world scenario, you would use a weather API.
    return {
        "city": args.city,
        "country": "N/A",
        "temp_c": 20.0,
        "condition": "Sunny",
        "humidity": 60.0,
    }

