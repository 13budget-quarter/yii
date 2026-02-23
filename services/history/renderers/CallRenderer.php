<?php

declare(strict_types=1);

namespace app\services\history\renderers;

use app\contracts\HistoryRendererInterface;
use app\models\Call;
use app\models\History;

/**
 * Renderer for call events: incoming and outgoing calls.
 */
final class CallRenderer implements HistoryRendererInterface
{
    public function renderBody(History $model): string
    {
        $call = $model->call;
        if ($call === null) {
            return '<i>Deleted</i>';
        }

        $body = $call->totalStatusText;
        $disposition = $call->getTotalDisposition(false);
        if ($disposition !== '') {
            $body .= " <span class='text-grey'>{$disposition}</span>";
        }

        return $body;
    }

    public function renderIcon(History $model): string
    {
        $call = $model->call;
        if ($call === null) {
            return 'md-phone-missed bg-red';
        }

        return $call->status === Call::STATUS_ANSWERED
            ? 'md-phone bg-green'
            : 'md-phone-missed bg-red';
    }

    public function renderFooter(History $model): string
    {
        return '';
    }

    public function isIncoming(History $model): bool
    {
        $call = $model->call;

        return $call !== null
            && $call->status === Call::STATUS_ANSWERED
            && $call->direction === Call::DIRECTION_INCOMING;
    }
}
