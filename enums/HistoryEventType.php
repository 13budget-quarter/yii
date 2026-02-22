<?php

declare(strict_types=1);

namespace app\enums;

use Yii;

/**
 * Enum representing all history event types.
 *
 * To add a new event type:
 * 1. Add a new case here
 * 2. Add a label in {@see self::label()}
 * 3. Create a renderer implementing {@see \app\contracts\HistoryRendererInterface}
 * 4. Register the renderer in {@see \app\services\history\HistoryRendererFactory}
 */
enum HistoryEventType: string
{
    case CreatedTask = 'created_task';
    case UpdatedTask = 'updated_task';
    case CompletedTask = 'completed_task';

    case IncomingSms = 'incoming_sms';
    case OutgoingSms = 'outgoing_sms';

    case IncomingCall = 'incoming_call';
    case OutgoingCall = 'outgoing_call';

    case IncomingFax = 'incoming_fax';
    case OutgoingFax = 'outgoing_fax';

    case CustomerChangeType = 'customer_change_type';
    case CustomerChangeQuality = 'customer_change_quality';

    public function label(): string
    {
        return match ($this) {
            self::CreatedTask => Yii::t('app', 'Task created'),
            self::UpdatedTask => Yii::t('app', 'Task updated'),
            self::CompletedTask => Yii::t('app', 'Task completed'),
            self::IncomingSms => Yii::t('app', 'Incoming message'),
            self::OutgoingSms => Yii::t('app', 'Outgoing message'),
            self::IncomingCall => Yii::t('app', 'Incoming call'),
            self::OutgoingCall => Yii::t('app', 'Outgoing call'),
            self::IncomingFax => Yii::t('app', 'Incoming fax'),
            self::OutgoingFax => Yii::t('app', 'Outgoing fax'),
            self::CustomerChangeType => Yii::t('app', 'Type changed'),
            self::CustomerChangeQuality => Yii::t('app', 'Property changed'),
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
}
