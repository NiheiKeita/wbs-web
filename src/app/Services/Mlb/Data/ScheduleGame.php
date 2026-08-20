<?php

namespace App\Services\Mlb\Data;

readonly class ScheduleGame
{
    public function __construct(
        public int $gamePk,
        public GameMode $mode,
        public string $gameDateUtc,
        public int $homeTeamId,
        public string $homeTeamName,
        public int $homeScore,
        public int $awayTeamId,
        public string $awayTeamName,
        public int $awayScore,
    ) {
    }

    /**
     * @param array<string, mixed> $game
     */
    public static function fromApiArray(array $game): self
    {
        return new self(
            gamePk: (int) $game['gamePk'],
            mode: GameMode::fromAbstractGameState($game['status']['abstractGameState'] ?? 'Preview'),
            gameDateUtc: $game['gameDate'],
            homeTeamId: (int) $game['teams']['home']['team']['id'],
            homeTeamName: $game['teams']['home']['team']['name'],
            homeScore: (int) ($game['teams']['home']['score'] ?? 0),
            awayTeamId: (int) $game['teams']['away']['team']['id'],
            awayTeamName: $game['teams']['away']['team']['name'],
            awayScore: (int) ($game['teams']['away']['score'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(bool $recommended): array
    {
        return [
            'gamePk' => $this->gamePk,
            'mode' => $this->mode->value,
            'gameDateUtc' => $this->gameDateUtc,
            'homeTeamId' => $this->homeTeamId,
            'homeTeamName' => $this->homeTeamName,
            'homeScore' => $this->homeScore,
            'awayTeamId' => $this->awayTeamId,
            'awayTeamName' => $this->awayTeamName,
            'awayScore' => $this->awayScore,
            'recommended' => $recommended,
        ];
    }
}
