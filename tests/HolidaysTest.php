<?php
namespace Tests;

use App\Holidays;
use PHPUnit\Framework\TestCase;

class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [['date' => '2027-03-01', 'localName' => 'Dan nezavisnosti', 'name' => 'Independence Day',
                 'countryCode' => 'BA', 'global' => false, 'counties' => ['BA-BIH']]];

        $this->assertSame([
            'country' => 'Bosnia and Herzegovina', 'year' => 2027, 'count' => 1,
            'holidays' => [[
                'date' => '2027-03-01', 'weekday' => 'Sunday', 'name' => 'Independence Day',
                'localName' => 'Dan nezavisnosti', 'regional' => true,
            ]],
        ], Holidays::summarize('Bosnia and Herzegovina', 2027, $raw));
    }

    public function test_summarize_of_an_empty_answer_has_no_holidays(): void
    {
        $result = Holidays::summarize('Croatia', 2027, []);

        $this->assertSame(0, $result['count']);
        $this->assertSame([], $result['holidays']);
    }

    public function test_summarize_skips_a_holiday_without_a_date(): void
    {
        $raw = [['name' => 'Broken'], ['date' => '2027-01-01', 'name' => "New Year's Day"]];

        $result = Holidays::summarize('Austria', 2027, $raw);

        $this->assertSame(1, $result['count']);
        $this->assertSame("New Year's Day", $result['holidays'][0]['localName']);
    }

    public function test_parse_year_accepts_only_years_in_the_range(): void
    {
        $this->assertSame(2027, Holidays::parseYear('2027'));
        $this->assertNull(Holidays::parseYear('1900'));
        $this->assertNull(Holidays::parseYear('abc'));
    }
}
