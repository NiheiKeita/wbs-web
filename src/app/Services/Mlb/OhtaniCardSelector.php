<?php

namespace App\Services\Mlb;

class OhtaniCardSelector
{
    public function resolve(?int $currentPitcherId, ?int $currentBatterId): ?string
    {
        $ohtaniId = (int) config('services.mlb.ohtani_player_id');

        if ($currentPitcherId === $ohtaniId) {
            return 'pitcher';
        }

        if ($currentBatterId === $ohtaniId) {
            return 'batter';
        }

        return null;
    }
}
