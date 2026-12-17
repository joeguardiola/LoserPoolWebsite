<?php

namespace LoserPool\Tests\Integration;

use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/*
 * Where the season starts and stops, by the calendar alone.
 *
 * lp_regular_season_over() gates the things that only make sense while weeks
 * are still being played: the Saturday reminder, and health.php's complaint
 * that schedule snapshots have stopped changing. Both misfired in the
 * offseason without it.
 */
final class SeasonBoundaryTest extends TestCase
{
    protected function tearDown(): void
    {
        lp_clock(null, true);
    }

    /** @return array<string, array{string, bool, bool}> */
    public static function moments(): array
    {
        return [
            'preseason'                  => ['2026-08-29 12:00:00', false, false],
            'week 1 opens'               => ['2026-09-08 00:00:00', true, false],
            'mid season'                 => ['2026-12-16 12:00:00', true, false],
            /* 2026 week 18 is played Saturday 9 January 2027. */
            'week 18 Saturday'           => ['2027-01-09 20:00:00', true, false],
            'Monday after week 18'       => ['2027-01-11 23:59:59', true, false],
            'Tuesday after week 18'      => ['2027-01-12 00:00:00', true, true],
            'offseason, day-of-year low' => ['2027-03-01 12:00:00', true, true],
        ];
    }

    /** @dataProvider moments */
    #[DataProvider('moments')]
    public function testSeasonBoundaries(string $when, bool $inProgress, bool $over): void
    {
        lp_clock(new DateTimeImmutable($when, new DateTimeZone('America/Chicago')));

        $this->assertSame($inProgress, lp_season_in_progress(), 'in progress');
        $this->assertSame($over, lp_regular_season_over(), 'over');
    }
}
