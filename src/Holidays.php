<?php
namespace App;

/**
 * Pure functions: no network, no database - easy to test.
 */
class Holidays
{
    /** The countries the page offers. */
    public const COUNTRIES = [
        'BA' => 'Bosnia and Herzegovina',
        'HR' => 'Croatia',
        'RS' => 'Serbia',
        'SI' => 'Slovenia',
        'AT' => 'Austria',
        'DE' => 'Germany',
    ];

    public const MIN_YEAR = 2020;
    public const MAX_YEAR = 2030;

    /** Text from the URL -> a year we accept, or null. */
    public static function parseYear(string $value): ?int
    {
        $year = filter_var($value, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => self::MIN_YEAR, 'max_range' => self::MAX_YEAR],
        ]);
        return $year === false ? null : $year;
    }

    /** The raw Nager.Date answer -> only what the page needs. */
    public static function summarize(string $country, int $year, array $raw): array
    {
        $holidays = [];
        foreach ($raw as $item) {
            if (!isset($item['date'], $item['name'])) {
                continue;                          // skip an incomplete holiday
            }
            $holidays[] = [
                'date'      => $item['date'],
                'weekday'   => (new \DateTimeImmutable($item['date']))->format('l'),
                'name'      => $item['name'],
                'localName' => $item['localName'] ?? $item['name'],
                'regional'  => !($item['global'] ?? true),   // not in the whole country
            ];
        }
        return [
            'country'  => $country,
            'year'     => $year,
            'count'    => count($holidays),
            'holidays' => $holidays,
        ];
    }
}
