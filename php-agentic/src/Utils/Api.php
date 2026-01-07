<?php

declare(strict_types=1);

namespace App\Utils;

final class Api
{
    public static function getData(): array
    {
        $ch = curl_init('https://jsonplaceholder.typicode.com/posts');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response_body = curl_exec($ch);
        if ($response_body === false) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new \RuntimeException("Error fetching data: {$error}");
        }

        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status < 200 || $status >= 300) {
            throw new \RuntimeException("JSONPlaceholder returned HTTP {$status}");
        }

        $data = json_decode($response_body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('Invalid JSON response.');
        }

        return $data;
    }
}
