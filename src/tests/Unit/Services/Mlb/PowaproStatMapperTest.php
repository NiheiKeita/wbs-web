<?php

namespace Tests\Unit\Services\Mlb;

use App\Services\Mlb\PowaproStatMapper;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PowaproStatMapperTest extends TestCase
{
    /**
     * @return array<string, array{0: array<string, mixed>, 1: string, 2: string}>
     */
    public static function battingProvider(): array
    {
        return [
            'elite hitter' => [['avg' => '.320', 'slg' => '.600', 'stolenBases' => 30, 'baseOnBalls' => 80, 'strikeOuts' => 90], 'S', 'S'],
            'average hitter' => [
                ['avg' => '.250', 'slg' => '.400', 'stolenBases' => 5, 'baseOnBalls' => 30, 'strikeOuts' => 100],
                'B',
                'B',
            ],
            'weak hitter' => [['avg' => '.180', 'slg' => '.280', 'stolenBases' => 0, 'baseOnBalls' => 10, 'strikeOuts' => 150], 'D', 'D'],
        ];
    }

    #[DataProvider('battingProvider')]
    public function test_maps_batting_line_to_expected_grade(array $seasonBatting, string $expectedMeet, string $expectedPower): void
    {
        $stats = (new PowaproStatMapper())->mapBatterStats($seasonBatting);

        $this->assertSame($expectedMeet, $stats->meet);
        $this->assertSame($expectedPower, $stats->power);
    }

    public function test_maps_pitching_line_and_pitch_history_to_expected_grade(): void
    {
        $stats = (new PowaproStatMapper())->mapPitcherStats(
            ['walksPer9Inn' => '1.8', 'gamesStarted' => 20, 'inningsPitched' => '130.0'],
            [98.0, 99.0, 97.5],
            ['FF' => 40, 'SL' => 20],
        );

        $this->assertSame('S', $stats->velocity);
        $this->assertSame('S', $stats->control);
        $this->assertSame('S', $stats->stamina);
        $this->assertCount(2, $stats->pitchTypes);
        $this->assertSame('FF', $stats->pitchTypes[0]->code);
    }

    public function test_defaults_to_d_grade_when_pitcher_has_no_pitch_history_yet(): void
    {
        $stats = (new PowaproStatMapper())->mapPitcherStats(
            ['walksPer9Inn' => 99, 'gamesStarted' => 1, 'inningsPitched' => '0.0'],
            [],
            [],
        );

        $this->assertSame('D', $stats->velocity);
        $this->assertSame([], $stats->pitchTypes);
    }
}
