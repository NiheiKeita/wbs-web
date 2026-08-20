<?php

namespace Tests\Unit\Services\Mlb;

use App\Services\Mlb\OhtaniCardSelector;
use Tests\TestCase;

class OhtaniCardSelectorTest extends TestCase
{
    public function test_returns_pitcher_when_ohtani_is_the_current_pitcher(): void
    {
        config(['services.mlb.ohtani_player_id' => 660271]);

        $result = (new OhtaniCardSelector())->resolve(660271, 12345);

        $this->assertSame('pitcher', $result);
    }

    public function test_returns_batter_when_ohtani_is_the_current_batter(): void
    {
        config(['services.mlb.ohtani_player_id' => 660271]);

        $result = (new OhtaniCardSelector())->resolve(99999, 660271);

        $this->assertSame('batter', $result);
    }

    public function test_returns_null_when_ohtani_is_in_neither_role(): void
    {
        config(['services.mlb.ohtani_player_id' => 660271]);

        $result = (new OhtaniCardSelector())->resolve(11111, 22222);

        $this->assertNull($result);
    }
}
