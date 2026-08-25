<?php

namespace App\Services\Mlb;

use App\Services\Mlb\Data\LiveGameData;

interface MlbAdapterInterface
{
    /**
     * @return \App\Services\Mlb\Data\ScheduleGame[] today's (Asia/Tokyo) Dodgers/Padres target games
     */
    public function getTodayGames(): array;

    public function getLiveGame(int $gamePk): LiveGameData;

    /**
     * @return \App\Services\Mlb\Data\PlayerCard[]
     */
    public function getTeamRoster(int $teamId, string $teamName): array;
}
