<?php

declare(strict_types=1);

use app\enums\HistoryEventType;
use app\models\search\HistorySearch;
use app\services\history\HistoryRendererFactory;

/** @var $model HistorySearch */

if (!isset($this->params['__rendererFactory'])) {
    $this->params['__rendererFactory'] = new HistoryRendererFactory();
}

$factory = $this->params['__rendererFactory'];
$renderer = $factory->getRenderer($model);
$eventType = HistoryEventType::tryFrom($model->event);

$isStatusChange = $eventType === HistoryEventType::CustomerChangeType
    || $eventType === HistoryEventType::CustomerChangeQuality;

if ($isStatusChange) {
    $attribute = match ($eventType) {
        HistoryEventType::CustomerChangeType => 'type',
        HistoryEventType::CustomerChangeQuality => 'quality',
    };

    $oldLabel = $eventType === HistoryEventType::CustomerChangeType
        ? \app\enums\CustomerType::labelFrom($model->getDetailOldValue($attribute))
        : \app\enums\CustomerQuality::labelFrom($model->getDetailOldValue($attribute));

    $newLabel = $eventType === HistoryEventType::CustomerChangeType
        ? \app\enums\CustomerType::labelFrom($model->getDetailNewValue($attribute))
        : \app\enums\CustomerQuality::labelFrom($model->getDetailNewValue($attribute));

    echo $this->render('_item_statuses_change', [
        'model' => $model,
        'oldValue' => $oldLabel ?: null,
        'newValue' => $newLabel ?: null,
    ]);
} else {
    $params = [
        'user' => $model->user,
        'body' => $renderer->renderBody($model),
        'iconClass' => $renderer->renderIcon($model),
        'footerDatetime' => $model->ins_ts,
    ];

    $footer = $renderer->renderFooter($model);
    if ($footer !== '') {
        $params['footer'] = $footer;
    }

    if ($renderer->isIncoming($model)) {
        $params['iconIncome'] = true;
    }

    $call = $eventType === HistoryEventType::IncomingCall || $eventType === HistoryEventType::OutgoingCall
        ? $model->call
        : null;
    if ($call?->comment) {
        $params['content'] = $call->comment;
    }

    echo $this->render('_item_common', $params);
}
