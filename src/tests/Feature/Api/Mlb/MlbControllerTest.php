<?php

namespace Tests\Feature\Api\Mlb;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MlbControllerTest extends TestCase
{
    private function basicAuthHeaders(): array
    {
        return ['Authorization' => 'Basic ' . base64_encode(
            config('app.basicauth_user') . ':' . config('app.basicauth_password')
        )];
    }

    public function test_today_games_returns_resolved_schedule(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-08-20 09:40:00', 'Asia/Tokyo'));
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/mlb/schedule_dodgers.json')), true);
        Http::fake(['statsapi.mlb.com/*' => Http::response($fixture, 200)]);

        $response = $this->withHeaders($this->basicAuthHeaders())
            ->getJson('/api/mlb/games/today');

        $response->assertOk();
        $response->assertJsonStructure(['games' => [['gamePk', 'mode', 'recommended']]]);
    }

    public function test_live_game_returns_parsed_payload(): void
    {
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/mlb/live_feed_live.json')), true);
        Http::fake(['statsapi.mlb.com/*' => Http::response($fixture, 200)]);

        $response = $this->withHeaders($this->basicAuthHeaders())
            ->getJson('/api/mlb/games/824318/live');

        $response->assertOk();
        $response->assertJsonPath('mode', 'live');
        $response->assertJsonPath('stale', false);
    }

    public function test_live_game_falls_back_to_cached_payload_when_upstream_fails(): void
    {
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/mlb/live_feed_live.json')), true);
        Http::fake(['statsapi.mlb.com/*' => Http::sequence()
            ->push($fixture, 200)
            ->push([], 500)
            ->push([], 500)
            ->push([], 500)]);

        $this->withHeaders($this->basicAuthHeaders())->getJson('/api/mlb/games/824318/live')->assertOk();
        $response = $this->withHeaders($this->basicAuthHeaders())->getJson('/api/mlb/games/824318/live');

        $response->assertOk();
        $response->assertJsonPath('stale', true);
    }

    public function test_roster_returns_players_for_a_known_team(): void
    {
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/mlb/roster_dodgers.json')), true);
        Http::fake(['statsapi.mlb.com/*' => Http::response($fixture, 200)]);

        $response = $this->withHeaders($this->basicAuthHeaders())
            ->getJson('/api/mlb/roster/dodgers');

        $response->assertOk();
        $response->assertJsonPath('team', 'dodgers');
        $response->assertJsonCount(2, 'players');
    }

    public function test_roster_returns_404_for_an_unknown_team(): void
    {
        $response = $this->withHeaders($this->basicAuthHeaders())
            ->getJson('/api/mlb/roster/yankees');

        $response->assertStatus(404);
    }

    public function test_rejects_requests_without_basic_auth(): void
    {
        $response = $this->getJson('/api/mlb/games/today');

        $response->assertStatus(401);
    }

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        config(['app.is_basicauth' => true]);
    }

    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }
}
