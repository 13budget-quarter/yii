<?php

declare(strict_types=1);

namespace app\services\history;

use app\contracts\HistoryRendererInterface;
use app\enums\HistoryEventType;
use app\models\History;
use app\services\history\renderers\CallRenderer;
use app\services\history\renderers\CustomerChangeQualityRenderer;
use app\services\history\renderers\CustomerChangeTypeRenderer;
use app\services\history\renderers\DefaultRenderer;
use app\services\history\renderers\FaxRenderer;
use app\services\history\renderers\SmsRenderer;
use app\services\history\renderers\TaskRenderer;

/**
 * Factory that resolves the appropriate renderer for a given history event type.
 *
 * Renderers are cached per type to avoid repeated instantiation.
 */
final class HistoryRendererFactory
{
    /** @var array<string, HistoryRendererInterface> */
    private array $cache = [];

    private DefaultRenderer $defaultRenderer;

    public function __construct()
    {
        $this->defaultRenderer = new DefaultRenderer();
    }

    public function getRenderer(History $model): HistoryRendererInterface
    {
        return $this->getRendererByEvent($model->event);
    }

    public function getRendererByEvent(string $event): HistoryRendererInterface
    {
        if (isset($this->cache[$event])) {
            return $this->cache[$event];
        }

        $eventType = HistoryEventType::tryFrom($event);
        $renderer = $eventType !== null
            ? $this->createRenderer($eventType)
            : $this->defaultRenderer;

        $this->cache[$event] = $renderer;

        return $renderer;
    }

    private function createRenderer(HistoryEventType $type): HistoryRendererInterface
    {
        return match ($type) {
            HistoryEventType::CreatedTask,
            HistoryEventType::UpdatedTask,
            HistoryEventType::CompletedTask => new TaskRenderer(),

            HistoryEventType::IncomingSms,
            HistoryEventType::OutgoingSms => new SmsRenderer(),

            HistoryEventType::IncomingCall,
            HistoryEventType::OutgoingCall => new CallRenderer(),

            HistoryEventType::IncomingFax,
            HistoryEventType::OutgoingFax => new FaxRenderer(),

            HistoryEventType::CustomerChangeType => new CustomerChangeTypeRenderer(),
            HistoryEventType::CustomerChangeQuality => new CustomerChangeQualityRenderer(),
        };
    }
}
