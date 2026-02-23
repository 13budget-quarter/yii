<?php

declare(strict_types=1);

namespace tests\unit\services;

use app\enums\HistoryEventType;
use app\contracts\HistoryRendererInterface;
use app\models\History;
use app\services\history\HistoryRendererFactory;
use app\services\history\renderers\CallRenderer;
use app\services\history\renderers\CustomerChangeQualityRenderer;
use app\services\history\renderers\CustomerChangeTypeRenderer;
use app\services\history\renderers\DefaultRenderer;
use app\services\history\renderers\FaxRenderer;
use app\services\history\renderers\SmsRenderer;
use app\services\history\renderers\TaskRenderer;
use PHPUnit\Framework\TestCase;

/**
 * @covers \app\services\history\HistoryRendererFactory
 */
class HistoryRendererFactoryTest extends TestCase
{
    private HistoryRendererFactory $factory;

    protected function setUp(): void
    {
        $this->factory = new HistoryRendererFactory();
    }

    /**
     * @dataProvider eventToRendererProvider
     */
    public function testReturnsCorrectRendererForEventType(string $event, string $expectedClass): void
    {
        $renderer = $this->factory->getRendererByEvent($event);
        $this->assertInstanceOf($expectedClass, $renderer);
    }

    /**
     * @return array<string, array{string, class-string<HistoryRendererInterface>}>
     */
    public static function eventToRendererProvider(): array
    {
        return [
            'created_task' => ['created_task', TaskRenderer::class],
            'updated_task' => ['updated_task', TaskRenderer::class],
            'completed_task' => ['completed_task', TaskRenderer::class],
            'incoming_sms' => ['incoming_sms', SmsRenderer::class],
            'outgoing_sms' => ['outgoing_sms', SmsRenderer::class],
            'incoming_call' => ['incoming_call', CallRenderer::class],
            'outgoing_call' => ['outgoing_call', CallRenderer::class],
            'incoming_fax' => ['incoming_fax', FaxRenderer::class],
            'outgoing_fax' => ['outgoing_fax', FaxRenderer::class],
            'customer_change_type' => ['customer_change_type', CustomerChangeTypeRenderer::class],
            'customer_change_quality' => ['customer_change_quality', CustomerChangeQualityRenderer::class],
        ];
    }

    public function testReturnsDefaultRendererForUnknownEvent(): void
    {
        $renderer = $this->factory->getRendererByEvent('some_unknown_event');
        $this->assertInstanceOf(DefaultRenderer::class, $renderer);
    }

    public function testRendererIsCachedPerEvent(): void
    {
        $renderer1 = $this->factory->getRendererByEvent('incoming_sms');
        $renderer2 = $this->factory->getRendererByEvent('incoming_sms');

        $this->assertSame($renderer1, $renderer2, 'Same event should return the same cached renderer instance');
    }

    public function testGetRendererByModelDelegatesToGetRendererByEvent(): void
    {
        $model = new History();
        $model->event = 'outgoing_call';

        $renderer = $this->factory->getRenderer($model);
        $this->assertInstanceOf(CallRenderer::class, $renderer);
    }

    public function testAllHistoryEventTypesHaveRenderers(): void
    {
        foreach (HistoryEventType::cases() as $case) {
            $renderer = $this->factory->getRendererByEvent($case->value);
            $this->assertInstanceOf(
                HistoryRendererInterface::class,
                $renderer,
                "Event type '{$case->value}' should have a non-default renderer"
            );
            $this->assertNotInstanceOf(
                DefaultRenderer::class,
                $renderer,
                "Event type '{$case->value}' should NOT fall back to DefaultRenderer"
            );
        }
    }
}
