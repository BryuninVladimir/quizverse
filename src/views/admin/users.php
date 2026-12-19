<?php

use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Пользователи';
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
                'username',
                'email:email',
                [
                    'attribute' => 'role',
                    'format' => 'html',
                    'value' => function ($model) {
                        $class = 'role-' . $model->role;
                        $label = $model->getRoleLabel();
                        return "<span class='user-role-badge {$class}'>{$label}</span>";
                    }
                ],
                [
                    'attribute' => 'status',
                    'value' => function ($model) {
                        return $model->status == 10 ? 'Активен' : 'Заблокирован';
                    }
                ],
                [
                    'attribute' => 'created_at',
                    'format' => ['date', 'php:d.m.Y H:i'],
                ],
            ],
        ]); ?>
    </div>
</div>
