<?php

declare(strict_types=1);

namespace tests\unit\services;

use app\services\export\HistoryExportService;
use app\services\history\HistoryRendererFactory;
use PHPUnit\Framework\TestCase;

/**
 * @covers \app\services\export\HistoryExportService
 */
class HistoryExportServiceTest extends TestCase
{
    public function testServiceCanBeInstantiated(): void
    {
        $service = new HistoryExportService();
        $this->assertInstanceOf(HistoryExportService::class, $service);
    }

    public function testServiceAcceptsCustomRendererFactory(): void
    {
        $factory = new HistoryRendererFactory();
        $service = new HistoryExportService($factory);
        $this->assertInstanceOf(HistoryExportService::class, $service);
    }

    public function testBatchSizeIsPositive(): void
    {
        // Access the constant via reflection to verify it's a reasonable batch size
        $reflection = new \ReflectionClass(HistoryExportService::class);
        $batchSize = $reflection->getConstant('BATCH_SIZE');

        $this->assertGreaterThan(0, $batchSize);
        $this->assertLessThanOrEqual(1000, $batchSize, 'Batch size should be reasonable to avoid memory issues');
    }
}
