import unittest
from tools import custom_greeting, fetch_weather, CustomGreetingArgs, FetchWeatherArgs

class TestTools(unittest.TestCase):
    def test_custom_greeting(self):
        args = CustomGreetingArgs(name="Uday")
        self.assertEqual(custom_greeting(args), "Hello, Uday!")

    def test_fetch_weather(self):
        args = FetchWeatherArgs(city="London")
        weather = fetch_weather(args)
        self.assertEqual(weather["city"], "London")
        self.assertIn("temp_c", weather)
        self.assertIn("condition", weather)

if __name__ == "__main__":
    unittest.main()
