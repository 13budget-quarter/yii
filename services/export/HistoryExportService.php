<?php

declare(strict_types=1);

namespace app\services\export;

use app\models\History;
use app\services\history\HistoryRendererFactory;
use Yii;
use yii\db\ActiveQuery;

/**
 * Service for streaming history data export.
 *
 * Uses batch processing to avoid loading the entire dataset into memory.
 */
final class HistoryExportService
{
    private const BATCH_SIZE = 500;

    private HistoryRendererFactory $rendererFactory;

    public function __construct(?HistoryRendererFactory $rendererFactory = null)
    {
        $this->rendererFactory = $rendererFactory ?? new HistoryRendererFactory();
    }

    public function exportCsv(ActiveQuery $query, string $filename = 'history'): void
    {
        $filename .= '-' . date('Y-m-d_His') . '.csv';

        $response = Yii::$app->response;
        $response->format = \yii\web\Response::FORMAT_RAW;
        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', "attachment; filename=\"{$filename}\"");
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');

        $response->send();

        $output = fopen('php://output', 'w');
        if ($output === false) {
            return;
        }

        // UTF-8 BOM
        fwrite($output, "\xEF\xBB\xBF");

        fputcsv($output, [
            Yii::t('app', 'Date'),
            Yii::t('app', 'User'),
            Yii::t('app', 'Type'),
            Yii::t('app', 'Event'),
            Yii::t('app', 'Message'),
        ]);

        $query->with(['customer', 'user', 'sms', 'task', 'call', 'fax']);

        /** @var History[] $batch */
        foreach ($query->batch(self::BATCH_SIZE) as $batch) {
            foreach ($batch as $model) {
                $renderer = $this->rendererFactory->getRenderer($model);

                fputcsv($output, [
                    $model->ins_ts,
                    $model->user?->username ?? Yii::t('app', 'System'),
                    $model->object,
                    $model->eventText,
                    strip_tags($renderer->renderBody($model)),
                ]);
            }
            fflush($output);

            if (ob_get_level() > 0) {
                ob_flush();
            }
            flush();
        }

        fclose($output);
    }
}
