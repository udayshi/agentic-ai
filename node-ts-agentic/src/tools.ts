export function customGreeting(args: { name: string }): string {
  return `Hello, ${args.name}!`;
}

export function fetchWeather(args: { city: string }): {
  city: string;
  country: string;
  temp_c: number;
  condition: string;
  humidity: number;
} {
  return {
    city: args.city,
    country: "N/A",
    temp_c: 20.0,
    condition: "Sunny",
    humidity: 60.0,
  };
}
