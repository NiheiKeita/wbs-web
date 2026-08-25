<?php

namespace Tests\Unit\Services\Mlb;

use App\Services\Mlb\MlbAdapter;
use App\Services\Mlb\MlbApiClient;
use App\Services\Mlb\OhtaniCardSelector;
use App\Services\Mlb\PlayerFlavorMapper;
use App\Services\Mlb\PowaproStatMapper;
use App\Services\Mlb\TodayGameResolver;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MlbAdapterTest extends TestCase
{
    private function adapter(): MlbAdapter
    {
        $client = new MlbApiClient();

        return new MlbAdapter(
            $client,
            new TodayGameResolver($client),
            new PowaproStatMapper(),
            new OhtaniCardSelector(),
            new PlayerFlavorMapper(),
        );
    }

    public function test_parses_live_game_matchup_and_runners(): void
    {
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/mlb/live_feed_live.json')), true);
        Http::fake(['statsapi.mlb.com/*' => Http::response($fixture, 200)]);

        $game = $this->adapter()->getLiveGame(824318);

        $this->assertSame('live', $game->mode->value);
        $this->assertSame(5, $game->inning);
        $this->assertTrue($game->isTopInning);
        $this->assertSame(1, $game->outs);
        $this->assertTrue($game->runners->second);
        $this->assertFalse($game->runners->first);
        $this->assertSame(222222, $game->currentPitcher->id);
        $this->assertSame(333333, $game->currentBatter->id);
        $this->assertCount(1, $game->nextBatters);
        $this->assertSame(444444, $game->nextBatters[0]->id);
        $this->assertSame('A', $game->currentPitcher->pitcherStats->velocity);
        $this->assertStringContainsString('/people/222222/headshot/silo/current', $game->currentPitcher->photoUrl);
        $this->assertSame('投手', $game->currentPitcher->flavor->positionLabel);
    }

    public function test_preview_mode_uses_probable_pitcher(): void
    {
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/mlb/live_feed_preview.json')), true);
        Http::fake(['statsapi.mlb.com/*' => Http::response($fixture, 200)]);

        $game = $this->adapter()->getLiveGame(900001);

        $this->assertSame('preview', $game->mode->value);
        $this->assertNotNull($game->currentPitcher);
        $this->assertSame(555555, $game->currentPitcher->id);
        $this->assertNull($game->currentBatter);
    }

    public function test_final_mode_has_no_poll_interval(): void
    {
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/mlb/live_feed_final.json')), true);
        Http::fake(['statsapi.mlb.com/*' => Http::response($fixture, 200)]);

        $game = $this->adapter()->getLiveGame(824000);

        $this->assertSame('final', $game->mode->value);
        $this->assertNull($game->mode->pollIntervalHintMs());
    }

    public function test_parses_team_roster_into_batter_and_pitcher_cards(): void
    {
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/mlb/roster_dodgers.json')), true);
        Http::fake(['statsapi.mlb.com/*' => Http::response($fixture, 200)]);

        $players = $this->adapter()->getTeamRoster(119, 'Los Angeles Dodgers');

        $this->assertCount(2, $players);

        $pitcher = $players[0];
        $this->assertSame('pitcher', $pitcher->cardType);
        $this->assertSame(111222, $pitcher->id);
        $this->assertNull($pitcher->pitcherStats->velocity);
        $this->assertSame('LOS ANGELES', $pitcher->teamCityLabel);

        $batter = $players[1];
        $this->assertSame('batter', $batter->cardType);
        $this->assertSame(333444, $batter->id);
        $this->assertSame('S', $batter->batterStats->meet);
    }
}
