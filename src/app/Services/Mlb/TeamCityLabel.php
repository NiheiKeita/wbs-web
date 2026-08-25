<?php

namespace App\Services\Mlb;

class TeamCityLabel
{
    public static function from(string $fullTeamName): string
    {
        $parts = explode(' ', trim($fullTeamName));

        if (count($parts) <= 1) {
            return strtoupper($fullTeamName);
        }

        array_pop($parts);

        return strtoupper(implode(' ', $parts));
    }
}
