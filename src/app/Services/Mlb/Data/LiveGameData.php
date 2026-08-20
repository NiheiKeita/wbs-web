<?php

namespace App\Services\Mlb\Data;

readonly class LiveGameData
{
    /**
     * @param PlayerCard[] $nextBatters
     */
    public function __construct(
        public int $gamePk,
        public GameMode $mode,
        public int $inning,
        public bool $isTopInning,
        public int $outs,
        public int $balls,
        public int $strikes,
        public Runners $runners,
        public int $homeScore,
        public string $homeTeamName,
        public int $awayScore,
        public string $awayTeamName,
        public ?PlayerCard $currentPitcher,
        public ?PlayerCard $currentBatter,
        public array $nextBatters,
        public ?string $defaultTappableCard,
        public bool $stale,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'gamePk' => $this->gamePk,
            'mode' => $this->mode->value,
            'pollIntervalHintMs' => $this->mode->pollIntervalHintMs(),
            'inning' => $this->inning,
            'isTopInning' => $this->isTopInning,
            'outs' => $this->outs,
            'balls' => $this->balls,
            'strikes' => $this->strikes,
            'runners' => $this->runners->toArray(),
            'homeScore' => $this->homeScore,
            'homeTeamName' => $this->homeTeamName,
            'awayScore' => $this->awayScore,
            'awayTeamName' => $this->awayTeamName,
            'currentPitcher' => $this->currentPitcher?->toArray(),
            'currentBatter' => $this->currentBatter?->toArray(),
            'nextBatters' => array_map(fn (PlayerCard $p) => $p->toArray(), $this->nextBatters),
            'defaultTappableCard' => $this->defaultTappableCard,
            'stale' => $this->stale,
        ];
    }

    public function withStale(bool $stale): self
    {
        return new self(
            $this->gamePk,
            $this->mode,
            $this->inning,
            $this->isTopInning,
            $this->outs,
            $this->balls,
            $this->strikes,
            $this->runners,
            $this->homeScore,
            $this->homeTeamName,
            $this->awayScore,
            $this->awayTeamName,
            $this->currentPitcher,
            $this->currentBatter,
            $this->nextBatters,
            $this->defaultTappableCard,
            $stale,
        );
    }
}
