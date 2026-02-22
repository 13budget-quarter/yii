<?php

declare(strict_types=1);

namespace app\services\history\renderers;

use app\contracts\HistoryRendererInterface;
use app\models\History;

/**
 * Renderer for fax events: incoming and outgoing faxes.
 */
final class FaxRenderer implements HistoryRendererInterface
{
    public function renderBody(History $model): string
    {
        return $model->eventText;
    }

    public function renderIcon(History $model): string
    {
        return 'fa-fax bg-green';
    }

    public function renderFooter(History $model): string
    {
        $fax = $model->fax;
        if ($fax === null) {
            return '';
        }

        return $fax->getTypeText();
    }

    public function isIncoming(History $model): bool
    {
        return false;
    }
}
