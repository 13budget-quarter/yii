<?php

declare(strict_types=1);

namespace app\models;

use app\enums\CustomerQuality;
use app\enums\CustomerType;
use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%customer}}".
 *
 * @property int $id
 * @property string $name
 */
class Customer extends ActiveRecord
{
    const QUALITY_ACTIVE = 'active';
    const QUALITY_REJECTED = 'rejected';
    const QUALITY_COMMUNITY = 'community';
    const QUALITY_UNASSIGNED = 'unassigned';
    const QUALITY_TRICKLE = 'trickle';

    const TYPE_LEAD = 'lead';
    const TYPE_DEAL = 'deal';
    const TYPE_LOAN = 'loan';

    public static function tableName(): string
    {
        return '{{%customer}}';
    }

    public function rules(): array
    {
        return [
            [['name'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'name' => Yii::t('app', 'Name'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function getQualityTexts(): array
    {
        return CustomerQuality::labels();
    }

    public static function getQualityTextByQuality(?string $quality): string
    {
        return CustomerQuality::labelFrom($quality);
    }

    /**
     * @return array<string, string>
     */
    public static function getTypeTexts(): array
    {
        return CustomerType::labels();
    }

    public static function getTypeTextByType(?string $type): string
    {
        return CustomerType::labelFrom($type);
    }
}