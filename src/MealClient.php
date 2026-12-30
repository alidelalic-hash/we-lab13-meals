<?php
namespace App;

/** The only class that talks to TheMealDB. "1" in the URL is its public test key. */
class MealClient
{
    private const URL = 'https://www.themealdb.com/api/json/v1/1/search.php';

    public function search(string $name): array
    {
        $url = self::URL . '?' . http_build_query(['s' => $name]);
        $context = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('The meal API cannot be reached.');
        }
        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The meal API sent no JSON.');
        }
        return $data;
    }
}
