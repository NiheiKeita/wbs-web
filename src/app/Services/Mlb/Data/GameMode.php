<?php

namespace App\Services\Mlb\Data;

enum GameMode: string
{
    case Preview = 'preview';
    case Live = 'live';
    case Final = 'final';

    public static function fromAbstractGameState(string $abstractGameState): self
    {
        return match ($abstractGameState) {
            'Live' => self::Live,
            'Final' => self::Final,
            default => self::Preview,
        };
    }

    public function pollIntervalHintMs(): ?int
    {
        return match ($this) {
            self::Live => 7000,
            self::Preview => 120000,
            self::Final => null,
        };
    }
}
