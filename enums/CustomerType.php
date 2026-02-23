<?php

declare(strict_types=1);

namespace app\enums;

use Yii;

/**
 * Customer type classification.
 */
enum CustomerType: string
{
    case Lead = 'lead';
    case Deal = 'deal';
    case Loan = 'loan';

    public function label(): string
    {
        return match ($this) {
            self::Lead => Yii::t('app', 'Lead'),
            self::Deal => Yii::t('app', 'Deal'),
            self::Loan => Yii::t('app', 'Loan'),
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
