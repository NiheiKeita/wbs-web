<?php

namespace App\Services\Mlb;

class MlbHeadshotUrl
{
    public static function forPlayer(int $playerId): string
    {
        return 'https://img.mlbstatic.com/mlb-photos/image/upload/'
            . 'd_people:generic:headshot:silo:current.png/r_max/w_320,q_auto:best'
            . "/v1/people/{$playerId}/headshot/silo/current";
    }
}
