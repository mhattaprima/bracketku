<?php

namespace App\Enums;

enum MatchStatus: string
{
    case Pending = 'pending';
    case Ready = 'ready';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Ready => 'Siap Main',
            self::Completed => 'Selesai',
        };
    }
}
