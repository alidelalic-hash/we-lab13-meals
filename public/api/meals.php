<?php
// GET /api/meals.php?name=chicken  ->  [{"name":"...","category":"...",...}]
require __DIR__ . '/../../vendor/autoload.php';

use App\Meal;
use App\MealClient;

header('Content-Type: application/json');

$name = $_GET['name'] ?? '';
if (!is_string($name) || trim($name) === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Enter a meal name.']);
    exit;
}

try {
    echo json_encode(Meal::summarize((new MealClient())->search(trim($name))));
} catch (Throwable $e) {
    http_response_code(502);
    echo json_encode(['error' => $e->getMessage()]);
}
