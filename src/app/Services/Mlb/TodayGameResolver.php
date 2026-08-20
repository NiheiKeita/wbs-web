<?php

namespace App\Services\Mlb;

use App\Services\Mlb\Data\GameMode;
use App\Services\Mlb\Data\ScheduleGame;
use Carbon\CarbonImmutable;

class TodayGameResolver
{
    public function __construct(
        private readonly MlbApiClient $client,
    ) {
    }

    /**
     * Resolve today's (Asia/Tokyo) target game for a single team: the live game if one
     * is in progress, otherwise the soonest upcoming game, otherwise today's finished game.
     */
    public function resolveForTeam(int $teamId): ?ScheduleGame
    {
        $tokyoToday = CarbonImmutable::now('Asia/Tokyo')->toDateString();

        $window = $this->fetchWindow($teamId, $tokyoToday);
        $todaysGames = array_values(array_filter(
            $window,
            fn (ScheduleGame $game) => CarbonImmutable::parse($game->gameDateUtc)
                ->setTimezone('Asia/Tokyo')
                ->toDateString() === $tokyoToday
        ));

        if (count($todaysGames) === 0) {
            return null;
        }

        foreach ($todaysGames as $game) {
            if ($game->mode === GameMode::Live) {
                return $game;
            }
        }

        $upcoming = array_values(array_filter($todaysGames, fn (ScheduleGame $g) => $g->mode === GameMode::Preview));
        if (count($upcoming) > 0) {
            usort($upcoming, fn (ScheduleGame $a, ScheduleGame $b) => strcmp($a->gameDateUtc, $b->gameDateUtc));
            return $upcoming[0];
        }

        return $todaysGames[0];
    }

    /**
     * @return ScheduleGame[]
     */
    private function fetchWindow(int $teamId, string $tokyoToday): array
    {
        $center = CarbonImmutable::parse($tokyoToday, 'Asia/Tokyo');

        $response = $this->client->getSchedule([
            'sportId' => 1,
            'teamId' => $teamId,
            'startDate' => $center->subDay()->toDateString(),
            'endDate' => $center->addDay()->toDateString(),
        ]);

        $games = [];
        foreach ($response['dates'] ?? [] as $date) {
            foreach ($date['games'] ?? [] as $game) {
                $games[] = ScheduleGame::fromApiArray($game);
            }
        }

        return $games;
    }
}
