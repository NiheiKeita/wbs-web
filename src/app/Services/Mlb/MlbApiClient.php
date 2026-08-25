<?php

namespace App\Services\Mlb;

use Illuminate\Support\Facades\Http;
use Throwable;

class MlbApiClient
{
    /**
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function getSchedule(array $params): array
    {
        return $this->get('/api/v1/schedule', $params);
    }

    /**
     * @return array<string, mixed>
     */
    public function getLiveFeed(int $gamePk): array
    {
        return $this->get("/api/v1.1/game/{$gamePk}/feed/live");
    }

    /**
     * @return array<string, mixed>
     */
    public function getRoster(int $teamId): array
    {
        return $this->get("/api/v1/teams/{$teamId}/roster", [
            'rosterType' => 'active',
            'hydrate' => 'person(stats(type=season,group=[hitting,pitching]))',
        ]);
    }

    /**
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    private function get(string $path, array $params = []): array
    {
        try {
            $response = Http::baseUrl(config('services.mlb.base_url'))
                ->timeout(5)
                ->retry(2, 250)
                ->get($path, $params);
        } catch (Throwable $e) {
            throw new MlbApiException("MLB API request failed: {$path}", 0, $e);
        }

        if (!$response->successful()) {
            throw new MlbApiException("MLB API returned status {$response->status()} for {$path}");
        }

        return $response->json() ?? [];
    }
}
