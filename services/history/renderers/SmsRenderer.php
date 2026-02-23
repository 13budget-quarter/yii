<?php

declare(strict_types=1);

namespace app\services\history\renderers;

use app\contracts\HistoryRendererInterface;
use app\models\History;
use app\models\Sms;
use Yii;

/**
 * Renderer for SMS events: incoming and outgoing messages.
 */
final class SmsRenderer implements HistoryRendererInterface
{
    public function renderBody(History $model): string
    {
        return $model->sms?->message ?? '';
    }

    public function renderIcon(History $model): string
    {
        return 'icon-sms bg-dark-blue';
    }

    public function renderFooter(History $model): string
    {
        $sms = $model->sms;
        if ($sms === null) {
            return '';
        }

        if ($sms->direction === Sms::DIRECTION_INCOMING) {
            return Yii::t('app', 'Incoming message from {number}', [
                'number' => $sms->phone_from ?? '',
            ]);
        }

        return Yii::t('app', 'Sent message to {number}', [
            'number' => $sms->phone_to ?? '',
        ]);
    }

    public function isIncoming(History $model): bool
    {
        return $model->sms?->direction === Sms::DIRECTION_INCOMING;
    }
}
