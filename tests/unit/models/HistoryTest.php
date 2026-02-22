<?php

declare(strict_types=1);

namespace tests\unit\models;

use app\enums\HistoryEventType;
use app\models\History;
use PHPUnit\Framework\TestCase;

/**
 * @covers \app\models\History
 */
class HistoryTest extends TestCase
{
    public function testGetEventTypeReturnsEnumForValidEvent(): void
    {
        $model = new History();
        $model->event = 'incoming_sms';

        $this->assertSame(HistoryEventType::IncomingSms, $model->getEventType());
    }

    public function testGetEventTypeReturnsNullForUnknownEvent(): void
    {
        $model = new History();
        $model->event = 'unknown_event_type';

        $this->assertNull($model->getEventType());
    }

    public function testGetEventTextReturnsLabelForValidEvent(): void
    {
        $model = new History();
        $model->event = 'incoming_call';

        $text = $model->getEventText();
        $this->assertNotEmpty($text);
        $this->assertIsString($text);
    }

    public function testGetEventTextReturnsFallbackForUnknownEvent(): void
    {
        $model = new History();
        $model->event = 'some_future_event';

        $this->assertSame('some_future_event', $model->getEventText());
    }

    public function testGetDetailOldValueFromJson(): void
    {
        $model = new History();
        $model->detail = json_encode([
            'changedAttributes' => [
                'quality' => [
                    'old' => 'active',
                    'new' => 'rejected',
                ],
            ],
        ]);
        // Reset cached detail by triggering afterFind
        $model->afterFind();

        $this->assertSame('active', $model->getDetailOldValue('quality'));
    }

    public function testGetDetailNewValueFromJson(): void
    {
        $model = new History();
        $model->detail = json_encode([
            'changedAttributes' => [
                'type' => [
                    'old' => 'lead',
                    'new' => 'deal',
                ],
            ],
        ]);
        $model->afterFind();

        $this->assertSame('deal', $model->getDetailNewValue('type'));
    }

    public function testGetDetailReturnsNullForMissingAttribute(): void
    {
        $model = new History();
        $model->detail = json_encode([
            'changedAttributes' => [
                'quality' => [
                    'old' => 'active',
                    'new' => 'rejected',
                ],
            ],
        ]);
        $model->afterFind();

        $this->assertNull($model->getDetailOldValue('nonexistent'));
    }

    public function testGetDetailReturnsNullWhenDetailIsNull(): void
    {
        $model = new History();
        $model->detail = null;
        $model->afterFind();

        $this->assertNull($model->getDetailOldValue('quality'));
        $this->assertNull($model->getDetailNewValue('quality'));
    }

    public function testGetDetailReturnsNullWhenDetailIsEmpty(): void
    {
        $model = new History();
        $model->detail = '';
        $model->afterFind();

        $this->assertNull($model->getDetailOldValue('quality'));
    }

    public function testGetDetailDataFromJson(): void
    {
        $model = new History();
        $model->detail = json_encode([
            'data' => [
                'phone' => '+1234567890',
            ],
        ]);
        $model->afterFind();

        $this->assertSame('+1234567890', $model->getDetailData('phone'));
    }

    public function testDecodedDetailIsCached(): void
    {
        $model = new History();
        $model->detail = json_encode([
            'changedAttributes' => [
                'quality' => ['old' => 'a', 'new' => 'b'],
                'type' => ['old' => 'lead', 'new' => 'deal'],
            ],
        ]);
        $model->afterFind();

        // Multiple calls should use the same cached decoded object
        $val1 = $model->getDetailOldValue('quality');
        $val2 = $model->getDetailNewValue('quality');
        $val3 = $model->getDetailOldValue('type');

        $this->assertSame('a', $val1);
        $this->assertSame('b', $val2);
        $this->assertSame('lead', $val3);
    }

    public function testGetEventTextsReturnsAllLabels(): void
    {
        $texts = History::getEventTexts();
        $this->assertIsArray($texts);
        $this->assertNotEmpty($texts);

        foreach (HistoryEventType::cases() as $case) {
            $this->assertArrayHasKey($case->value, $texts);
        }
    }
}
