package main

import "fmt"

type Weather struct {
	City      string  `json:"city"`
	Country   string  `json:"country"`
	TempC     float64 `json:"temp_c"`
	Condition string  `json:"condition"`
	Humidity  float64 `json:"humidity"`
}

func customGreeting(args map[string]any) string {
	name, _ := args["name"].(string)
	return fmt.Sprintf("Hello, %s!", name)
}

func fetchWeather(args map[string]any) Weather {
	city, _ := args["city"].(string)
	return Weather{
		City:      city,
		Country:   "N/A",
		TempC:     20.0,
		Condition: "Sunny",
		Humidity:  60.0,
	}
}
