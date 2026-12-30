<?php
namespace App;

/**
 * The only class that talks to the outside world. Nager.Date needs no API key.
 */
class HolidayClient
{
    private const URL = 'https://date.nager.at/api/v3/PublicHolidays';

    public function forYear(int $year, string $country): array
    {
        $url = self::URL . '/' . $year . '/' . rawurlencode($country);
        $context = stream_context_create(['http' => ['timeout' => 8]]);
        // Without ignore_errors, a 4xx/5xx answer also gives false.
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('The holiday API cannot be reached.');
        }
        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The holiday API sent no JSON.');
        }
        return $data;
    }
}
