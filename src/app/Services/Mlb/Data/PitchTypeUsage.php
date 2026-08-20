<?php

namespace App\Services\Mlb\Data;

readonly class PitchTypeUsage
{
    public function __construct(
        public string $code,
        public string $name,
        public string $breakGlyph,
        public int $count,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'name' => $this->name,
            'breakGlyph' => $this->breakGlyph,
            'count' => $this->count,
        ];
    }
}
