<?php

declare(strict_types=1);

use app\models\History;
use yii\helpers\Html;

/* @var $model History */
/* @var $oldValue string|null */
/* @var $newValue string|null */
/* @var $content string|null */
?>

    <div class="bg-success">
        <?= Html::encode($model->eventText) . ' ' .
            "<span class='badge badge-pill badge-warning'>" . ($oldValue !== null ? Html::encode($oldValue) : "<i>not set</i>") . "</span>" .
            " &#8594; " .
            "<span class='badge badge-pill badge-success'>" . ($newValue !== null ? Html::encode($newValue) : "<i>not set</i>") . "</span>";
        ?>

        <span><?= \app\widgets\DateTime\DateTime::widget(['dateTime' => $model->ins_ts]) ?></span>
    </div>

<?php if ($model->user !== null): ?>
    <div class="bg-info"><?= Html::encode($model->user->username) ?></div>
<?php endif; ?>

<?php if (isset($content) && $content): ?>
    <div class="bg-info">
        <?= Html::encode($content) ?>
    </div>
<?php endif; ?>