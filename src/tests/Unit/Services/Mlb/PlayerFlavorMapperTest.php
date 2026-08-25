<?php

namespace Tests\Unit\Services\Mlb;

use App\Services\Mlb\Data\BatterStats;
use App\Services\Mlb\Data\PitcherStats;
use App\Services\Mlb\PlayerFlavorMapper;
use Tests\TestCase;

class PlayerFlavorMapperTest extends TestCase
{
    public function test_closer_gets_closer_archetype_and_special_ability(): void
    {
        $stats = new PitcherStats(velocity: 'S', control: 'A', stamina: 'D', pitchTypes: []);
        $flavor = (new PlayerFlavorMapper())->forPitcher(
            'P',
            'R',
            'R',
            ['saves' => 30, 'gamesStarted' => 0, 'strikeoutsPer9Inn' => 12.0],
            $stats,
        );

        $this->assertSame('投手', $flavor->positionLabel);
        $this->assertSame('右投右打', $flavor->throwsBatsLabel);
        $this->assertSame('CLOSER', $flavor->archetypeLabel);
        $this->assertSame('守護神', $flavor->specialAbilityLabel);
        $this->assertContains('奪三振', $flavor->abilityTags);
        $this->assertStringContainsString('抑え投手', $flavor->scoutingPoint);
    }

    public function test_starter_with_no_standout_grade_has_no_special_ability(): void
    {
        $stats = new PitcherStats(velocity: 'C', control: 'C', stamina: 'B', pitchTypes: []);
        $flavor = (new PlayerFlavorMapper())->forPitcher(
            'P',
            'L',
            'L',
            ['saves' => 0, 'gamesStarted' => 28, 'strikeoutsPer9Inn' => 7.5],
            $stats,
        );

        $this->assertSame('STARTER', $flavor->archetypeLabel);
        $this->assertNull($flavor->specialAbilityLabel);
        $this->assertSame('左投左打', $flavor->throwsBatsLabel);
    }

    public function test_power_hitter_gets_power_archetype_and_special_ability(): void
    {
        $stats = new BatterStats(meet: 'B', power: 'S', speed: 'C', eye: 'B', vsLeft: 'B', vsRight: 'B');
        $flavor = (new PlayerFlavorMapper())->forBatter(
            'RF',
            'R',
            'R',
            ['stolenBases' => 2, 'homeRuns' => 35, 'avg' => '.260'],
            $stats,
        );

        $this->assertSame('POWER HITTER', $flavor->archetypeLabel);
        $this->assertSame('怪童', $flavor->specialAbilityLabel);
        $this->assertContains('長打力', $flavor->abilityTags);
        $this->assertStringContainsString('強打者', $flavor->scoutingPoint);
    }
}
