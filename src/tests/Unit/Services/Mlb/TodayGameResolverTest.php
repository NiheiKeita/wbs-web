<?php

namespace Tests\Unit\Services\Mlb;

use App\Services\Mlb\MlbApiClient;
use App\Services\Mlb\TodayGameResolver;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TodayGameResolverTest extends TestCase
{
    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }

    public function test_resolves_the_live_game_when_one_is_in_progress(): void
    {
        // 09:40 JST on 2026-08-20, mid-game, deep in the night for a US West Coast game.
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-08-20 09:40:00', 'Asia/Tokyo'));
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/mlb/schedule_dodgers.json')), true);
        Http::fake(['statsapi.mlb.com/*' => Http::response($fixture, 200)]);

        $resolver = new TodayGameResolver(new MlbApiClient());
        $game = $resolver->resolveForTeam(119);

        $this->assertNotNull($game);
        $this->assertSame(824318, $game->gamePk);
        $this->assertSame('live', $game->mode->value);
    }

    public function test_resolves_the_soonest_preview_game_when_multiple_are_scheduled(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-08-20 09:00:00', 'Asia/Tokyo'));
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/mlb/schedule_preview_only.json')), true);
        Http::fake(['statsapi.mlb.com/*' => Http::response($fixture, 200)]);

        $resolver = new TodayGameResolver(new MlbApiClient());
        $game = $resolver->resolveForTeam(119);

        $this->assertNotNull($game);
        $this->assertSame(900001, $game->gamePk);
    }

    public function test_falls_back_to_todays_final_game_when_nothing_is_live_or_upcoming(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-08-20 23:00:00', 'Asia/Tokyo'));
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/mlb/schedule_final_only.json')), true);
        Http::fake(['statsapi.mlb.com/*' => Http::response($fixture, 200)]);

        $resolver = new TodayGameResolver(new MlbApiClient());
        $game = $resolver->resolveForTeam(119);

        $this->assertNotNull($game);
        $this->assertSame(900010, $game->gamePk);
        $this->assertSame('final', $game->mode->value);
    }

    public function test_returns_null_when_no_game_falls_on_todays_tokyo_date(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-08-25 09:00:00', 'Asia/Tokyo'));
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/mlb/schedule_dodgers.json')), true);
        Http::fake(['statsapi.mlb.com/*' => Http::response($fixture, 200)]);

        $resolver = new TodayGameResolver(new MlbApiClient());
        $game = $resolver->resolveForTeam(119);

        $this->assertNull($game);
    }
}
