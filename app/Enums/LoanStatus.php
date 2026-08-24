<?php

declare(strict_types=1);

namespace App\Enums;

enum LoanStatus: int
{
    case ACTIVE = 1;
    case RETURNED = 2;
    case OVERDUE = 3;

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Активна',
            self::RETURNED => 'Возвращена',
            self::OVERDUE => 'Просрочена',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::ACTIVE => 'bg-primary',
            self::RETURNED => 'bg-success',
            self::OVERDUE => 'bg-danger',
        };
    }

    public function isReturned(): bool
    {
        return $this === self::RETURNED;
    }
}
