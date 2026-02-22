<?php

declare(strict_types=1);

namespace tests\unit\enums;

use app\enums\HistoryEventType;
use PHPUnit\Framework\TestCase;

/**
 * @covers \app\enums\HistoryEventType
 */
class HistoryEventTypeTest extends TestCase
{
    public function testAllCasesHaveLabels(): void
    {
        foreach (HistoryEventType::cases() as $case) {
            $label = $case->label();
            $this->assertNotEmpty($label, "Case {$case->name} should have a non-empty label");
            $this->assertIsString($label);
        }
    }

    public function testLabelsReturnsArrayWithAllCases(): void
    {
        $labels = HistoryEventType::labels();
        $this->assertCount(count(HistoryEventType::cases()), $labels);

        foreach (HistoryEventType::cases() as $case) {
            $this->assertArrayHasKey($case->value, $labels);
        }
    }

    public function testFromValidValue(): void
    {
        $type = HistoryEventType::from('incoming_sms');
        $this->assertSame(HistoryEventType::IncomingSms, $type);
    }

    public function testTryFromInvalidValueReturnsNull(): void
    {
        $result = HistoryEventType::tryFrom('nonexistent_event');
        $this->assertNull($result);
    }

    public function testFromInvalidValueThrowsException(): void
    {
        $this->expectException(\ValueError::class);
        HistoryEventType::from('nonexistent_event');
    }

    /**
     * @dataProvider eventValueProvider
     */
    public function testAllExpectedValuesExist(string $value): void
    {
        $type = HistoryEventType::tryFrom($value);
        $this->assertNotNull($type, "Event value '{$value}' should be a valid case");
    }

    /**
     * @return array<string, array{string}>
     */
    public static function eventValueProvider(): array
    {
        return [
            'created_task' => ['created_task'],
            'updated_task' => ['updated_task'],
            'completed_task' => ['completed_task'],
            'incoming_sms' => ['incoming_sms'],
            'outgoing_sms' => ['outgoing_sms'],
            'incoming_call' => ['incoming_call'],
            'outgoing_call' => ['outgoing_call'],
            'incoming_fax' => ['incoming_fax'],
            'outgoing_fax' => ['outgoing_fax'],
            'customer_change_type' => ['customer_change_type'],
            'customer_change_quality' => ['customer_change_quality'],
        ];
    }
}
