<?php

declare(strict_types=1);

namespace tests\unit\services\renderers;

use app\models\Call;
use app\models\History;
use app\models\Sms;
use app\services\history\renderers\CallRenderer;
use app\services\history\renderers\DefaultRenderer;
use app\services\history\renderers\SmsRenderer;
use PHPUnit\Framework\TestCase;

/**
 * @covers \app\services\history\renderers\SmsRenderer
 * @covers \app\services\history\renderers\CallRenderer
 * @covers \app\services\history\renderers\DefaultRenderer
 */
class RendererTest extends TestCase
{
    // ──── SmsRenderer ────

    public function testSmsRendererBodyReturnsMessageWhenSmsExists(): void
    {
        $sms = new Sms();
        $sms->message = 'Hello test message';

        $model = $this->createHistoryWithRelation('sms', $sms);
        $renderer = new SmsRenderer();

        $this->assertSame('Hello test message', $renderer->renderBody($model));
    }

    public function testSmsRendererBodyReturnsEmptyWhenSmsIsNull(): void
    {
        $model = $this->createHistoryWithRelation('sms', null);
        $renderer = new SmsRenderer();

        $this->assertSame('', $renderer->renderBody($model));
    }

    public function testSmsRendererIconIsConsistent(): void
    {
        $model = new History();
        $renderer = new SmsRenderer();

        $this->assertSame('icon-sms bg-dark-blue', $renderer->renderIcon($model));
    }

    public function testSmsRendererFooterIncoming(): void
    {
        $sms = new Sms();
        $sms->direction = Sms::DIRECTION_INCOMING;
        $sms->phone_from = '+1234567890';

        $model = $this->createHistoryWithRelation('sms', $sms);
        $renderer = new SmsRenderer();

        $footer = $renderer->renderFooter($model);
        $this->assertStringContainsString('+1234567890', $footer);
    }

    public function testSmsRendererFooterOutgoing(): void
    {
        $sms = new Sms();
        $sms->direction = Sms::DIRECTION_OUTGOING;
        $sms->phone_to = '+0987654321';

        $model = $this->createHistoryWithRelation('sms', $sms);
        $renderer = new SmsRenderer();

        $footer = $renderer->renderFooter($model);
        $this->assertStringContainsString('+0987654321', $footer);
    }

    public function testSmsRendererIsIncomingTrue(): void
    {
        $sms = new Sms();
        $sms->direction = Sms::DIRECTION_INCOMING;

        $model = $this->createHistoryWithRelation('sms', $sms);
        $renderer = new SmsRenderer();

        $this->assertTrue($renderer->isIncoming($model));
    }

    public function testSmsRendererIsIncomingFalseForOutgoing(): void
    {
        $sms = new Sms();
        $sms->direction = Sms::DIRECTION_OUTGOING;

        $model = $this->createHistoryWithRelation('sms', $sms);
        $renderer = new SmsRenderer();

        $this->assertFalse($renderer->isIncoming($model));
    }

    // ──── CallRenderer ────

    public function testCallRendererBodyShowsDeletedWhenCallIsNull(): void
    {
        $model = $this->createHistoryWithRelation('call', null);
        $renderer = new CallRenderer();

        $this->assertSame('<i>Deleted</i>', $renderer->renderBody($model));
    }

    public function testCallRendererIconGreenForAnswered(): void
    {
        $call = new Call();
        $call->status = Call::STATUS_ANSWERED;

        $model = $this->createHistoryWithRelation('call', $call);
        $renderer = new CallRenderer();

        $this->assertStringContainsString('bg-green', $renderer->renderIcon($model));
    }

    public function testCallRendererIconRedForNotAnswered(): void
    {
        $call = new Call();
        $call->status = Call::STATUS_NO_ANSWERED;

        $model = $this->createHistoryWithRelation('call', $call);
        $renderer = new CallRenderer();

        $this->assertStringContainsString('bg-red', $renderer->renderIcon($model));
    }

    public function testCallRendererIsIncomingTrueForAnsweredIncoming(): void
    {
        $call = new Call();
        $call->status = Call::STATUS_ANSWERED;
        $call->direction = Call::DIRECTION_INCOMING;

        $model = $this->createHistoryWithRelation('call', $call);
        $renderer = new CallRenderer();

        $this->assertTrue($renderer->isIncoming($model));
    }

    public function testCallRendererIsIncomingFalseForOutgoing(): void
    {
        $call = new Call();
        $call->status = Call::STATUS_ANSWERED;
        $call->direction = Call::DIRECTION_OUTGOING;

        $model = $this->createHistoryWithRelation('call', $call);
        $renderer = new CallRenderer();

        $this->assertFalse($renderer->isIncoming($model));
    }

    // ──── DefaultRenderer ────

    public function testDefaultRendererBodyReturnsEventText(): void
    {
        $model = new History();
        $model->event = 'incoming_sms';

        $renderer = new DefaultRenderer();
        $body = $renderer->renderBody($model);

        $this->assertNotEmpty($body);
    }

    public function testDefaultRendererIconIsConsistent(): void
    {
        $renderer = new DefaultRenderer();
        $model = new History();

        $this->assertSame('fa-gear bg-purple-light', $renderer->renderIcon($model));
    }

    public function testDefaultRendererFooterIsEmpty(): void
    {
        $renderer = new DefaultRenderer();
        $model = new History();

        $this->assertSame('', $renderer->renderFooter($model));
    }

    public function testDefaultRendererIsIncomingAlwaysFalse(): void
    {
        $renderer = new DefaultRenderer();
        $model = new History();

        $this->assertFalse($renderer->isIncoming($model));
    }

    // ──── Helpers ────

    /**
     * Create a History model stub with a populated relation cache.
     *
     * @param string $relationName The relation name ('sms', 'call', etc.)
     * @param object|null $relatedModel The related model instance or null
     */
    private function createHistoryWithRelation(string $relationName, ?object $relatedModel): History
    {
        $model = new History();
        $model->event = 'test_event';
        $model->populateRelation($relationName, $relatedModel);

        return $model;
    }
}
