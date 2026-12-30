<?php
namespace Tests;

use App\Meal;
use PHPUnit\Framework\TestCase;

class MealTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = ['meals' => [['idMeal' => '1', 'strMeal' => 'Burek', 'strCategory' => 'Beef',
                             'strArea' => 'Bosnian', 'strMealThumb' => 'burek.jpg']]];

        $this->assertSame(
            [['name' => 'Burek', 'category' => 'Beef', 'area' => 'Bosnian', 'image' => 'burek.jpg']],
            Meal::summarize($raw)
        );
    }

    public function test_summarize_returns_an_empty_list_when_nothing_matches(): void
    {
        $this->assertSame([], Meal::summarize(['meals' => null]));
    }
}
