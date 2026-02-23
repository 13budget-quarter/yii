<?php

declare(strict_types=1);

namespace app\services\history\renderers;

use app\contracts\HistoryRendererInterface;
use app\enums\CustomerType;
use app\models\History;

/**
 * Renderer for customer type change events.
 */
final class CustomerChangeTypeRenderer implements HistoryRendererInterface
{
    public function renderBody(History $model): string
    {
        $oldValue = CustomerType::labelFrom($model->getDetailOldValue('type'));
        $newValue = CustomerType::labelFrom($model->getDetailNewValue('type'));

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
