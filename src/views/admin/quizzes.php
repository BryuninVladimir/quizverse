<?php

use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Квизы';
?>
<div class="detail-container" style="padding: 2rem; max-width: 1200px; margin: 2rem auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="color: var(--text-primary); margin: 0;"><?= Html::encode($this->title) ?></h1>
        <a href="<?= Url::to(['/admin/index']) ?>" class="back-button" style="margin: 0;">
            <i class="fas fa-arrow-left"></i> Назад
        </a>
    </div>

    <div style="background: #16131f; border-radius: 1rem; padding: 1rem; border: 1px solid var(--border-subtle);">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-dark', 'style' => 'width: 100%; color: #fff; border-collapse: collapse;'],
            'headerRowOptions' => ['style' => 'background: rgba(255,255,255,0.05);'],
            'rowOptions' => ['style' => 'border-bottom: 1px solid rgba(255,255,255,0.05);'],
            'columns' => [
                'id',
                'slug',
                'title',
                [
                    'attribute' => 'difficulty',
                    'value' => function ($model) {
                        return $model->getDifficultyLabel();
                    }
                ],
                [
                    'label' => 'Вопросов',
                    'value' => function ($model) {
                        return count($model->questions);
                    }
                ],
                'time_limit',
                [
                    'attribute' => 'is_active',
                    'value' => function ($model) {
                        return $model->is_active ? 'Да' : 'Нет';
                    }
                ],
                'sort',
            ],
        ]); ?>
    </div>
</div>
