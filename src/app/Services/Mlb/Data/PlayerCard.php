<?php

namespace App\Services\Mlb\Data;

readonly class PlayerCard
{
    public function __construct(
        public int $id,
        public string $fullName,
        public ?string $jerseyNumber,
        public string $position,
        public string $batSide,
        public string $pitchHand,
        public string $cardType, // 'batter' | 'pitcher'
        public ?BatterStats $batterStats,
        public ?PitcherStats $pitcherStats,
        public string $photoUrl,
        public string $teamCityLabel,
        public PlayerFlavor $flavor,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'fullName' => $this->fullName,
            'jerseyNumber' => $this->jerseyNumber,
            'position' => $this->position,
            'batSide' => $this->batSide,
            'pitchHand' => $this->pitchHand,
            'cardType' => $this->cardType,
            'batterStats' => $this->batterStats?->toArray(),
            'pitcherStats' => $this->pitcherStats?->toArray(),
            'photoUrl' => $this->photoUrl,
            'teamCityLabel' => $this->teamCityLabel,
            'flavor' => $this->flavor->toArray(),
        ];
    }
}
