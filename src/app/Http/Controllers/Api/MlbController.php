<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Mlb\Data\GameMode;
use App\Services\Mlb\Data\PlayerCard;
use App\Services\Mlb\Data\ScheduleGame;
use App\Services\Mlb\MlbAdapterInterface;
use App\Services\Mlb\MlbApiException;
use App\Services\Mlb\TeamSlug;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class MlbController extends Controller
{
    public function __construct(
        private readonly MlbAdapterInterface $adapter,
    ) {
    }

    public function todayGames(): JsonResponse
    {
        try {
            $games = Cache::remember('mlb:today-games', 300, fn () => $this->adapter->getTodayGames());
        } catch (MlbApiException) {
            return response()->json(['games' => [], 'error' => 'upstream_unavailable'], 502);
        }

        $recommendedGamePk = $this->pickRecommended($games);

        return response()->json([
            'games' => array_map(
                fn (ScheduleGame $game) => $game->toArray($game->gamePk === $recommendedGamePk),
                $games,
            ),
        ]);
    }

    public function liveGame(int $gamePk): JsonResponse
    {
        $cacheKey = "mlb:live:{$gamePk}";

        try {
            $liveGame = $this->adapter->getLiveGame($gamePk);
            Cache::put($cacheKey, $liveGame, 15);

            return response()->json($liveGame->toArray());
        } catch (MlbApiException $e) {
            $cached = Cache::get($cacheKey);
            if ($cached !== null) {
                return response()->json($cached->withStale(true)->toArray());
            }

            return response()->json(['error' => 'upstream_unavailable'], 502);
        }
    }

    public function roster(string $team): JsonResponse
    {
        $teamId = TeamSlug::toTeamId($team);
        $teamName = TeamSlug::toDisplayName($team);
        if ($teamId === null || $teamName === null) {
            return response()->json(['error' => 'unknown_team'], 404);
        }

        try {
            $players = Cache::remember(
                "mlb:roster:{$teamId}",
                3600,
                fn () => $this->adapter->getTeamRoster($teamId, $teamName),
            );
        } catch (MlbApiException) {
            return response()->json(['players' => [], 'error' => 'upstream_unavailable'], 502);
        }

        return response()->json([
            'team' => $team,
            'players' => array_map(fn (PlayerCard $player) => $player->toArray(), $players),
        ]);
    }

    /**
     * @param ScheduleGame[] $games
     */
    private function pickRecommended(array $games): ?int
    {
        foreach ($games as $game) {
            if ($game->mode === GameMode::Live) {
                return $game->gamePk;
            }
        }

        $preview = array_values(array_filter($games, fn (ScheduleGame $g) => $g->mode === GameMode::Preview));
        usort($preview, fn (ScheduleGame $a, ScheduleGame $b) => strcmp($a->gameDateUtc, $b->gameDateUtc));
        if (count($preview) > 0) {
            return $preview[0]->gamePk;
        }

        return $games[0]->gamePk ?? null;
    }
}
