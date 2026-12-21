<?php

declare(strict_types=1);

namespace App\Enums;

enum SellingChannel: string
{
    case ECOMMERCE = 'ecommerce';
    case QUICK_COMMERCE = 'quick_commerce';
    case BOTH = 'both';

    public function label(): string
    {
        return match ($this) {
            self::ECOMMERCE => 'E-Commerce Only (Standard Delivery)',
            self::QUICK_COMMERCE => 'Quick Commerce Only (10-25 Min Express)',
            self::BOTH => 'Both (E-Commerce & Quick Commerce)',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::ECOMMERCE => 'E-Commerce Only',
            self::QUICK_COMMERCE => 'Quick Express Only',
            self::BOTH => 'Both (E-Comm + Quick)',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::ECOMMERCE => 'Pan-India & standard courier shipping (2-4 business days).',
            self::QUICK_COMMERCE => 'Hyperlocal 10-25 minute instant express delivery only.',
            self::BOTH => 'Sell on Pan-India E-Commerce AND 10-25 min Quick Commerce.',
        };
    }

    public function allowsEcommerce(): bool
    {
        return $this === self::ECOMMERCE || $this === self::BOTH;
    }

    public function allowsQuickCommerce(): bool
    {
        return $this === self::QUICK_COMMERCE || $this === self::BOTH;
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::ECOMMERCE => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800',
            self::QUICK_COMMERCE => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
            self::BOTH => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
        };
    }

    public static function fromQuickFlag(bool $isQuickEnabled): self
    {
        return $isQuickEnabled ? self::BOTH : self::ECOMMERCE;
    }
}
