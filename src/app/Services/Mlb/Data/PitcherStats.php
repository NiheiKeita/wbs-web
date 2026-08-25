<?php

namespace App\Services\Mlb\Data;

readonly class PitcherStats
{
    /**
     * @param PitchTypeUsage[] $pitchTypes
     */
    public function __construct(
        public ?string $velocity,
        public string $control,
        public string $stamina,
        public array $pitchTypes,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'velocity' => $this->velocity,
            'control' => $this->control,
            'stamina' => $this->stamina,
            'pitchTypes' => array_map(fn (PitchTypeUsage $p) => $p->toArray(), $this->pitchTypes),
        ];
    }
}
