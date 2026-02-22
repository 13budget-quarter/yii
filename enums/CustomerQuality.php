<?php

declare(strict_types=1);

namespace app\enums;

use Yii;

/**
 * Customer quality statuses.
 */
enum CustomerQuality: string
{
    case Active = 'active';
    case Rejected = 'rejected';
    case Community = 'community';
    case Unassigned = 'unassigned';
    case Trickle = 'trickle';

    public function label(): string
    {
        return match ($this) {
            self::Active => Yii::t('app', 'Active'),
            self::Rejected => Yii::t('app', 'Rejected'),
            self::Community => Yii::t('app', 'Community'),
            self::Unassigned => Yii::t('app', 'Unassigned'),
            self::Trickle => Yii::t('app', 'Trickle'),
        };
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        $labels = [];
        foreach (self::cases() as $case) {
            $labels[$case->value] = $case->label();
        }
        return $labels;
    }

    /**
     * Get label by raw value string, with fallback to the value itself.
     */
    public static function labelFrom(?string $value): string
    {
        if ($value === null) {
            return '';
        }
        $enum = self::tryFrom($value);
        return $enum?->label() ?? $value;
    }
}
