<?php

declare(strict_types=1);

namespace app\services\history\renderers;

use app\contracts\HistoryRendererInterface;
use app\models\History;

/**
 * Default/fallback renderer for unknown or unregistered event types.
 */
final class DefaultRenderer implements HistoryRendererInterface
{
    public function renderBody(History $model): string
    {
        return $model->eventText;
    }

    public function renderIcon(History $model): string
    {
        return 'fa-gear bg-purple-light';
    }

    public function renderFooter(History $model): string
    {
        return '';
    }

    public function isIncoming(History $model): bool
    {
        return false;
    }
}
