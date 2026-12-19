<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var array|null $result */

$this->title = 'Импорт квиза из JSON';
?>
<div class="detail-container" style="padding: 2rem; max-width: 800px; margin: 2rem auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="color: var(--text-primary); margin: 0;">
            <i class="fas fa-file-code" style="color: #34d399;"></i> <?= Html::encode($this->title) ?>
        </h1>
        <a href="<?= Url::to(['/admin/index']) ?>" class="back-button" style="margin: 0;">
            <i class="fas fa-arrow-left"></i> Назад
        </a>
    </div>

    <?php if ($result): ?>
        <div style="padding: 1.5rem; border-radius: 1rem; margin-bottom: 2rem; background: <?= $result['success'] ? 'rgba(34,197,94,0.1)' : 'rgba(239,68,68,0.1)' ?>; border: 1px solid <?= $result['success'] ? '#22c55e' : '#ef4444' ?>; color: #fff;">
            <h3 style="margin-bottom: 0.5rem;"><i class="fas <?= $result['success'] ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i> <?= Html::encode($result['message']) ?></h3>
            <?php if (isset($result['details'])): ?>
                <ul style="margin-left: 1.5rem; margin-top: 0.5rem; color: var(--text-secondary);">
                    <?php foreach ($result['details'] as $detail): ?>
                        <li><?= Html::encode($detail) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div style="background: #16131f; border-radius: 1rem; padding: 2rem; border: 1px solid var(--border-subtle);">
        <form method="post" enctype="multipart/form-data" action="<?= Url::to(['/admin/import']) ?>">
            <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: var(--text-secondary); margin-bottom: 0.5rem; font-weight: 500;">
                    Загрузите JSON-файл
                </label>
                <input type="file" name="jsonFile" accept=".json,application/json" required
                       style="width: 100%; padding: 1rem; background: rgba(255,255,255,0.04); border: 1.5px dashed var(--border-subtle); border-radius: 0.8rem; color: var(--text-primary); cursor: pointer;">
            </div>

            <button type="submit" class="start-quiz-btn" style="width: 100%; border: none;">
                <i class="fas fa-upload"></i> Загрузить и создать квиз
            </button>
        </form>
    </div>

    <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(255,255,255,0.02); border-radius: 1rem; border: 1px solid var(--border-subtle);">
        <h4 style="color: var(--text-primary); margin-bottom: 1rem;">Пример JSON-файла</h4>
        <pre style="background: #0b0a12; padding: 1rem; border-radius: 0.5rem; overflow-x: auto; color: #a855f7; font-size: 0.85rem;">
{
  "title": "Основы PHP",
  "slug": "php-basics",
  "description": "Проверьте свои знания основ языка PHP",
  "banner": "https://example.com/banner.jpg",
  "icon": "fa-code",
  "theme_color": "#6366f1",
  "difficulty": "easy",
  "time_limit": 30,
  "questions": [
    {
      "text": "С какого символа начинаются переменные в PHP?",
      "options": [
        { "text": "$", "is_correct": true },
        { "text": "#", "is_correct": false }
      ]
    }
  ]
}</pre>
    </div>
</div>
