<?php

namespace App\Services\Mlb;

class TeamSlug
{
    public static function toTeamId(string $slug): ?int
    {
        return match ($slug) {
            'dodgers' => (int) config('services.mlb.dodgers_team_id'),
            'padres' => (int) config('services.mlb.padres_team_id'),
            default => null,
        };
    }

    public static function toDisplayName(string $slug): ?string
    {
        return match ($slug) {
            'dodgers' => 'Los Angeles Dodgers',
            'padres' => 'San Diego Padres',
            default => null,
        };
    }
}
