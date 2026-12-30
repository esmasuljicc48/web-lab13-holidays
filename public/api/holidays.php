<?php
// GET /api/holidays.php?country=BA&year=2027  ->  {"country":"Bosnia and Herzegovina","year":2027,"count":...}
require __DIR__ . '/../../vendor/autoload.php';

use App\HolidayClient;
use App\Holidays;

header('Content-Type: application/json');

$code = $_GET['country'] ?? 'BA';
$yearText = $_GET['year'] ?? date('Y');
$year = is_string($yearText) ? Holidays::parseYear($yearText) : null;

if (!is_string($code) || !isset(Holidays::COUNTRIES[$code])) {
    http_response_code(400);
    echo json_encode(['error' => 'Unknown country. Use one of: ' . implode(', ', array_keys(Holidays::COUNTRIES))]);
    exit;
}
if ($year === null) {
    http_response_code(400);
    echo json_encode(['error' => 'The year must be from ' . Holidays::MIN_YEAR . ' to ' . Holidays::MAX_YEAR . '.']);
    exit;
}

try {
    $raw = (new HolidayClient())->forYear($year, $code);
    echo json_encode(Holidays::summarize(Holidays::COUNTRIES[$code], $year, $raw));
} catch (Throwable $e) {
    http_response_code(502);                       // 502 Bad Gateway: the API behind us failed
    echo json_encode(['error' => $e->getMessage()]);
}
