<?php

declare(strict_types=1);

namespace App;

final class Tools
{
    public static function customGreeting(array $args): string
    {
        return 'Hello, ' . $args['name'] . '!';
    }

    public static function fetchWeather(array $args): array
    {
        return [
            'city' => $args['city'],
            'country' => 'N/A',
            'temp_c' => 20.0,
            'condition' => 'Sunny',
            'humidity' => 60.0,
        ];
    }
}
