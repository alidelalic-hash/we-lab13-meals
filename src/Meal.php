<?php
namespace App;

/** Pure functions: no network - easy to test. */
class Meal
{
    /** The raw TheMealDB answer -> only what the page needs. */
    public static function summarize(array $raw): array
    {
        if (!array_key_exists('meals', $raw)) {
            throw new \InvalidArgumentException('The API answer has no meals field.');
        }
        // TheMealDB sends "meals": null when nothing matches.
        return array_map(fn (array $meal) => [
            'name'     => $meal['strMeal'] ?? 'Unknown',
            'category' => $meal['strCategory'] ?? 'Unknown',
            'area'     => $meal['strArea'] ?? 'Unknown',
            'image'    => $meal['strMealThumb'] ?? null,
        ], $raw['meals'] ?? []);
    }
}
