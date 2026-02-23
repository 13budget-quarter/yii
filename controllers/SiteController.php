<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\History;
use app\models\search\HistorySearch;
use app\services\export\HistoryExportService;
use Yii;
use yii\web\Controller;

class SiteController extends Controller
{
    private const ALLOWED_EXPORT_TYPES = ['csv'];

    /** {@inheritdoc} */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index');
    }

    public function actionExport(string $exportType = 'csv'): void
    {
        if (!in_array($exportType, self::ALLOWED_EXPORT_TYPES, true)) {
            throw new \yii\web\BadRequestHttpException('Invalid export type.');
        }

        $model = new HistorySearch();
        $model->load(Yii::$app->request->queryParams);

        $query = History::find()
            ->orderBy(['ins_ts' => SORT_DESC, 'id' => SORT_DESC]);

        $exportService = new HistoryExportService();
        $exportService->exportCsv($query);

        Yii::$app->end();
    }
}
