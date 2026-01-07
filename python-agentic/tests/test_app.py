import unittest
from unittest.mock import patch, Mock
from io import StringIO
import json
import app
import requests
from pydantic import ValidationError

class TestApp(unittest.TestCase):

    @patch('requests.post')
    def test_main_greeting(self, mock_post):
        # Mock the response from the Ollama API
        mock_response = Mock()
        mock_response.json.return_value = {
            'response': '{"tool": "custom_greeting", "args": {"name": "Bob"}}'
        }
        mock_response.raise_for_status.return_value = None
        mock_post.return_value = mock_response

        with patch('builtins.input', side_effect=['greet Uday', 'quit']):
            with patch('sys.stdout', new_callable=StringIO) as fake_out:
                app.main()
                output = fake_out.getvalue().strip()
                self.assertEqual(output, json.dumps("Hello, Uday!", indent=2))

    @patch('requests.post')
    def test_main_weather(self, mock_post):
        # Mock the response from the Ollama API
        mock_response = Mock()
        mock_response.json.return_value = {
            'response': '{"tool": "fetch_weather", "args": {"city": "Kathmandu"}}'
        }
        mock_response.raise_for_status.return_value = None
        mock_post.return_value = mock_response

        with patch('builtins.input', side_effect=['weather in Kathmandu', 'quit']):
            with patch('sys.stdout', new_callable=StringIO) as fake_out:
                app.main()
                output = fake_out.getvalue().strip()
                expected_output = {
                    "city": "Kathmandu",
                    "country": "N/A",
                    "temp_c": 20.0,
                    "condition": "Sunny",
                    "humidity": 60.0,
                }
                self.assertEqual(output, json.dumps(expected_output, indent=2))

    @patch('requests.post')
    def test_main_unknown_tool(self, mock_post):
        # Mock the response from the Ollama API
        mock_response = Mock()
        mock_response.json.return_value = {
            'response': '{"tool": "unknown_tool", "args": {}}'
        }
        mock_response.raise_for_status.return_value = None
        mock_post.return_value = mock_response

        with patch('builtins.input', side_effect=['do something random', 'quit']):
            with patch('sys.stdout', new_callable=StringIO) as fake_out:
                app.main()
                self.assertIn("Error: Tool 'unknown_tool' not found.", fake_out.getvalue())

    @patch('requests.post')
    def test_main_ollama_error(self, mock_post):
        # Mock a failed request to the Ollama API
        mock_post.side_effect = requests.exceptions.RequestException("Connection error")

        with patch('builtins.input', side_effect=['any input', 'quit']):
            with patch('sys.stdout', new_callable=StringIO) as fake_out:
                app.main()
                self.assertIn("Error connecting to Ollama", fake_out.getvalue())
    
    @patch('requests.post')
    def test_main_validation_error(self, mock_post):
        # Mock the response from the Ollama API with incorrect args
        mock_response = Mock()
        mock_response.json.return_value = {
            'response': '{"tool": "custom_greeting", "args": {"namex": "Bob"}}'
        }
        mock_response.raise_for_status.return_value = None
        mock_post.return_value = mock_response

        with patch('builtins.input', side_effect=['greet Bob', 'quit']):
            with patch('sys.stdout', new_callable=StringIO) as fake_out:
                app.main()
                output = fake_out.getvalue().strip()
                self.assertIn("Error validating tool arguments", output)


if __name__ == "__main__":
    unittest.main()
