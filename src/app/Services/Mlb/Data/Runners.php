<?php

namespace App\Services\Mlb\Data;

readonly class Runners
{
    public function __construct(
        public bool $first,
        public bool $second,
        public bool $third,
    ) {
    }

    /** @return array<string, bool> */
    public function toArray(): array
    {
        return [
            'first' => $this->first,
            'second' => $this->second,
            'third' => $this->third,
        ];
    }
}
