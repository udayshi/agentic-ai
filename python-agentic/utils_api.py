import requests


def get_data() -> list[dict]:
    """Fetch posts from JSONPlaceholder."""
    response = requests.get(
        "https://jsonplaceholder.typicode.com/posts",
        timeout=10,
    )
    response.raise_for_status()
    return response.json()
