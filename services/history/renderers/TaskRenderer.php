<?php

declare(strict_types=1);

namespace app\services\history\renderers;

use app\contracts\HistoryRendererInterface;
use app\models\History;

/**
 * Renderer for task-related events: created, updated, completed.
 */
final class TaskRenderer implements HistoryRendererInterface
{
    public function renderBody(History $model): string
    {
        $task = $model->task;
        $title = $task?->title ?? '';

        return "{$model->eventText}: {$title}";
    }

    public function renderIcon(History $model): string
    {
        return 'fa-check-square bg-yellow';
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
