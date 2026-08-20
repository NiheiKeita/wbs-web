<?php

namespace App\Services\Mlb\Data;

readonly class BatterStats
{
    public function __construct(
        public string $meet,
        public string $power,
        public string $speed,
        public string $eye,
        public string $vsLeft,
        public string $vsRight,
    ) {
    }

    /** @return array<string, string> */
    public function toArray(): array
    {
        return [
            'meet' => $this->meet,
            'power' => $this->power,
            'speed' => $this->speed,
            'eye' => $this->eye,
            'vsLeft' => $this->vsLeft,
            'vsRight' => $this->vsRight,
        ];
    }
}
