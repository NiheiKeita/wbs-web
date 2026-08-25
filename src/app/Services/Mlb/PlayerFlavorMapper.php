<?php

namespace App\Services\Mlb;

use App\Services\Mlb\Data\BatterStats;
use App\Services\Mlb\Data\PitcherStats;
use App\Services\Mlb\Data\PlayerFlavor;

class PlayerFlavorMapper
{
    /** @var array<string, string> */
    private const POSITION_JA = [
        'P' => '投手',
        'C' => '捕手',
        '1B' => '一塁手',
        '2B' => '二塁手',
        '3B' => '三塁手',
        'SS' => '遊撃手',
        'LF' => '左翼手',
        'CF' => '中堅手',
        'RF' => '右翼手',
        'OF' => '外野手',
        'DH' => '指名打者',
        'TWP' => '二刀流',
    ];

    /** @var array<string, string> */
    private const SIDE_JA = [
        'R' => '右',
        'L' => '左',
        'S' => '両',
    ];

    /**
     * @param array<string, mixed> $seasonStat raw seasonStats.pitching or seasonStats.batting
     */
    public function forPitcher(string $position, string $throwSide, string $batSide, array $seasonStat, PitcherStats $stats): PlayerFlavor
    {
        $archetype = $this->pitcherArchetype($seasonStat);

        return new PlayerFlavor(
            positionLabel: self::POSITION_JA[$position] ?? $position,
            throwsBatsLabel: $this->throwsBatsLabel($throwSide, $batSide),
            archetypeLabel: $archetype,
            specialAbilityLabel: $this->pitcherSpecialAbility($archetype, $stats),
            abilityTags: $this->pitcherAbilityTags($seasonStat, $stats),
            scoutingPoint: $this->pitcherScoutingPoint($archetype, $stats),
        );
    }

    /**
     * @param array<string, mixed> $seasonStat raw seasonStats.batting
     */
    public function forBatter(string $position, string $throwSide, string $batSide, array $seasonStat, BatterStats $stats): PlayerFlavor
    {
        $archetype = $this->batterArchetype($seasonStat);

        return new PlayerFlavor(
            positionLabel: self::POSITION_JA[$position] ?? $position,
            throwsBatsLabel: $this->throwsBatsLabel($throwSide, $batSide),
            archetypeLabel: $archetype,
            specialAbilityLabel: $this->batterSpecialAbility($archetype, $stats),
            abilityTags: $this->batterAbilityTags($stats),
            scoutingPoint: $this->batterScoutingPoint($archetype, $stats),
        );
    }

    private function throwsBatsLabel(string $throwSide, string $batSide): string
    {
        $throw = self::SIDE_JA[$throwSide] ?? $throwSide;
        $bat = self::SIDE_JA[$batSide] ?? $batSide;

        return "{$throw}投{$bat}打";
    }

    /**
     * @param array<string, mixed> $stat
     */
    private function pitcherArchetype(array $stat): string
    {
        $saves = (int) ($stat['saves'] ?? 0);
        $gamesStarted = (int) ($stat['gamesStarted'] ?? 0);
        $strikeoutsPer9 = (float) ($stat['strikeoutsPer9Inn'] ?? 0);

        return match (true) {
            $saves >= 15 => 'CLOSER',
            $gamesStarted >= 10 => 'STARTER',
            $strikeoutsPer9 >= 10.0 => 'POWER ARM',
            default => 'RELIEVER',
        };
    }

    /**
     * @param array<string, mixed> $stat
     */
    private function batterArchetype(array $stat): string
    {
        $stolenBases = (int) ($stat['stolenBases'] ?? 0);
        $homeRuns = (int) ($stat['homeRuns'] ?? 0);
        $avg = (float) ($stat['avg'] ?? 0);

        return match (true) {
            $homeRuns >= 20 => 'POWER HITTER',
            $stolenBases >= 15 => 'SPEEDSTER',
            $avg >= 0.290 => 'CONTACT HITTER',
            default => 'UTILITY',
        };
    }

    private function pitcherSpecialAbility(string $archetype, PitcherStats $stats): ?string
    {
        return match (true) {
            $archetype === 'CLOSER' && in_array($stats->control, ['S', 'A'], true) => '守護神',
            $stats->velocity === 'S' => '剛腕',
            $stats->control === 'S' => '制球職人',
            $stats->stamina === 'S' => '鉄腕',
            default => null,
        };
    }

    private function batterSpecialAbility(string $archetype, BatterStats $stats): ?string
    {
        return match (true) {
            $archetype === 'POWER HITTER' && $stats->power === 'S' => '怪童',
            $stats->power === 'S' => 'パワーヒッター',
            $stats->speed === 'S' => '俊足',
            $stats->meet === 'S' => 'アベレージヒッター',
            $stats->eye === 'S' => '選球眼◎',
            default => null,
        };
    }

    /**
     * @param array<string, mixed> $stat
     * @return string[]
     */
    private function pitcherAbilityTags(array $stat, PitcherStats $stats): array
    {
        $tags = [];
        $strikeoutsPer9 = (float) ($stat['strikeoutsPer9Inn'] ?? 0);

        if ($strikeoutsPer9 >= 9.0) {
            $tags[] = '奪三振';
        }
        if (in_array($stats->velocity, ['S', 'A'], true)) {
            $tags[] = 'ノビ◎';
        }
        if (in_array($stats->control, ['S', 'A'], true)) {
            $tags[] = '対ピンチ○';
        }

        return array_slice($tags, 0, 3);
    }

    /**
     * @return string[]
     */
    private function batterAbilityTags(BatterStats $stats): array
    {
        $tags = [];

        if (in_array($stats->meet, ['S', 'A'], true)) {
            $tags[] = '広角打法';
        }
        if (in_array($stats->power, ['S', 'A'], true)) {
            $tags[] = '長打力';
        }
        if (in_array($stats->speed, ['S', 'A'], true)) {
            $tags[] = '盗塁';
        }
        if (in_array($stats->eye, ['S', 'A'], true)) {
            $tags[] = '選球眼';
        }

        return array_slice($tags, 0, 3);
    }

    private function pitcherScoutingPoint(string $archetype, PitcherStats $stats): string
    {
        $role = match ($archetype) {
            'CLOSER' => '試合終盤に登場する抑え投手',
            'STARTER' => '先発として試合を作る投手',
            'POWER ARM' => '奪三振能力の高い投手',
            default => '中継ぎとして登板する投手',
        };

        $focus = match (true) {
            in_array($stats->velocity, ['S', 'A'], true) => '速球と空振りの多さ',
            $stats->control === 'S' => '安定した制球',
            $stats->stamina === 'S' => '長いイニングを投げ切るスタミナ',
            default => '駆け引き',
        };

        return "{$role}。{$focus}に注目。";
    }

    private function batterScoutingPoint(string $archetype, BatterStats $stats): string
    {
        $role = match ($archetype) {
            'POWER HITTER' => '長打力が魅力の強打者',
            'SPEEDSTER' => '俊足を活かした走塁が魅力の選手',
            'CONTACT HITTER' => '広角に打ち分けるアベレージヒッター',
            default => 'チームを支えるユーティリティプレーヤー',
        };

        $focus = match (true) {
            $stats->power === 'S' => '長打の確率',
            $stats->speed === 'S' => '盗塁のタイミング',
            $stats->eye === 'S' => '選球眼の良さ',
            default => 'ここ一番での勝負強さ',
        };

        return "{$role}。{$focus}に注目。";
    }
}
