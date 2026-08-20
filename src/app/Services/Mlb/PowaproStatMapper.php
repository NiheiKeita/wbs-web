<?php

namespace App\Services\Mlb;

use App\Services\Mlb\Data\BatterStats;
use App\Services\Mlb\Data\PitcherStats;
use App\Services\Mlb\Data\PitchTypeUsage;

class PowaproStatMapper
{
    /** @var array<string, string> pitch type code => arrow glyph representing its break */
    private const PITCH_BREAK_GLYPHS = [
        'ST' => '→→→', // Sweeper
        'SL' => '↘', // Slider
        'CU' => '↘', // Curveball
        'KC' => '↘',
        'SP' => '↓↓↓', // Splitter
        'FS' => '↓↓↓', // Forkball/Split-Finger
        'SI' => '↙', // Sinker
        'CH' => '↙',
        'FC' => '↖', // Cutter
        'FF' => '→', // Four-Seam Fastball
        'FT' => '→',
    ];

    /**
     * @param array<string, mixed> $seasonBatting seasonStats.batting from the MLB boxscore
     */
    public function mapBatterStats(array $seasonBatting): BatterStats
    {
        $avg = (float) ($seasonBatting['avg'] ?? 0);
        $slg = (float) ($seasonBatting['slg'] ?? 0);
        $stolenBases = (int) ($seasonBatting['stolenBases'] ?? 0);
        $baseOnBalls = (int) ($seasonBatting['baseOnBalls'] ?? 0);
        $strikeOuts = max(1, (int) ($seasonBatting['strikeOuts'] ?? 0));

        $meet = $this->grade($avg, [0.30, 0.27, 0.24, 0.21]);
        $power = $this->grade($slg, [0.55, 0.47, 0.40, 0.34]);
        $speed = $this->grade((float) $stolenBases, [25, 15, 8, 3]);
        $eye = $this->grade($baseOnBalls / $strikeOuts, [0.70, 0.50, 0.35, 0.22]);

        return new BatterStats(
            meet: $meet,
            power: $power,
            speed: $speed,
            eye: $eye,
            vsLeft: $meet,
            vsRight: $meet,
        );
    }

    /**
     * @param array<string, mixed> $seasonPitching seasonStats.pitching from the MLB boxscore
     * @param float[] $recentFastballSpeeds recent four-seam/sinker startSpeed readings (mph)
     * @param array<string, int> $pitchTypeCounts pitch type code => usage count this outing
     */
    public function mapPitcherStats(array $seasonPitching, array $recentFastballSpeeds, array $pitchTypeCounts): PitcherStats
    {
        $avgVelocity = count($recentFastballSpeeds) > 0
            ? array_sum($recentFastballSpeeds) / count($recentFastballSpeeds)
            : 0.0;
        $walksPer9 = (float) ($seasonPitching['walksPer9Inn'] ?? 99);
        $gamesStarted = max(1, (int) ($seasonPitching['gamesStarted'] ?? 1));
        $inningsPitched = (float) ($seasonPitching['inningsPitched'] ?? 0);
        $inningsPerStart = $inningsPitched / $gamesStarted;

        $velocity = $this->grade($avgVelocity, [98, 95, 92, 89]);
        $control = $this->gradeInverted($walksPer9, [2.0, 3.0, 4.0, 5.0]);
        $stamina = $this->grade($inningsPerStart, [6.0, 5.5, 5.0, 4.0]);

        $pitchTypes = [];
        arsort($pitchTypeCounts);
        foreach ($pitchTypeCounts as $code => $count) {
            $pitchTypes[] = new PitchTypeUsage(
                code: $code,
                name: $code,
                breakGlyph: self::PITCH_BREAK_GLYPHS[$code] ?? '·',
                count: $count,
            );
        }

        return new PitcherStats(
            velocity: $velocity,
            control: $control,
            stamina: $stamina,
            pitchTypes: $pitchTypes,
        );
    }

    /**
     * @param float[] $thresholds descending thresholds for S, A, B, C (below the last is D)
     */
    private function grade(float $value, array $thresholds): string
    {
        [$s, $a, $b, $c] = $thresholds;
        return match (true) {
            $value >= $s => 'S',
            $value >= $a => 'A',
            $value >= $b => 'B',
            $value >= $c => 'C',
            default => 'D',
        };
    }

    /**
     * Lower value is better (e.g. walks per 9 innings).
     *
     * @param float[] $thresholds ascending thresholds for S, A, B, C (above the last is D)
     */
    private function gradeInverted(float $value, array $thresholds): string
    {
        [$s, $a, $b, $c] = $thresholds;
        return match (true) {
            $value <= $s => 'S',
            $value <= $a => 'A',
            $value <= $b => 'B',
            $value <= $c => 'C',
            default => 'D',
        };
    }
}
