<?php

namespace App\Services\Mlb\Data;

readonly class PlayerFlavor
{
    /**
     * @param string[] $abilityTags
     */
    public function __construct(
        public string $positionLabel,
        public string $throwsBatsLabel,
        public string $archetypeLabel,
        public ?string $specialAbilityLabel,
        public array $abilityTags,
        public string $scoutingPoint,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'positionLabel' => $this->positionLabel,
            'throwsBatsLabel' => $this->throwsBatsLabel,
            'archetypeLabel' => $this->archetypeLabel,
            'specialAbilityLabel' => $this->specialAbilityLabel,
            'abilityTags' => $this->abilityTags,
            'scoutingPoint' => $this->scoutingPoint,
        ];
    }
}
