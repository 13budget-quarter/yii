<?php

declare(strict_types=1);

namespace app\services\history\renderers;

use app\contracts\HistoryRendererInterface;
use app\enums\CustomerQuality;
use app\models\History;

/**
 * Renderer for customer quality change events.
 */
final class CustomerChangeQualityRenderer implements HistoryRendererInterface
{
    public function renderBody(History $model): string
    {
        $oldValue = CustomerQuality::labelFrom($model->getDetailOldValue('quality'));
        $newValue = CustomerQuality::labelFrom($model->getDetailNewValue('quality'));

        return "{$model->eventText} "
            . ($oldValue ?: 'not set')
            . ' to '
            . ($newValue ?: 'not set');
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
