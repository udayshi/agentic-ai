import assert from "node:assert/strict";
import { test } from "node:test";
import { customGreeting, fetchWeather } from "../src/tools.js";

test("customGreeting returns a friendly greeting", () => {
  const result = customGreeting({ name: "Uday" });
  assert.equal(result, "Hello, Uday!");
});

test("fetchWeather returns a weather payload for the city", () => {
  const result = fetchWeather({ city: "Kathmandu" });

  assert.equal(result.city, "Kathmandu");
  assert.equal(result.country, "N/A");
  assert.equal(result.condition, "Sunny");
  assert.equal(result.temp_c, 20.0);
  assert.equal(result.humidity, 60.0);
});
