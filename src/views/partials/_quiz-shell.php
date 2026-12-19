<?php

/** @var string $themeColor */
/** @var string $title */

use yii\helpers\Html;

$themeColor = $themeColor ?? '#8b5cf6';
?>
<div id="qMainView">
    <div class="q-topbar">
        <h2 class="q-quiz-title" id="qTitle"><?= Html::encode($title ?? 'Квиз') ?></h2>
        <div class="q-tech-wrap">
            <button class="q-tech-btn" id="qTechBtn"><i class="fas fa-ellipsis-vertical"></i></button>
            <div class="q-tech-menu" id="qTechMenu">
                <button class="q-tech-item" id="qFinishBtn"><i class="fas fa-flag-checkered"></i> Завершить квиз</button>
                <button class="q-tech-item danger" id="qExitBtn"><i class="fas fa-sign-out-alt"></i> Выйти</button>
            </div>
        </div>
    </div>
    <div class="q-card" id="qCard">
        <div class="q-timer-bar">
            <div class="q-timer-fill" id="qTimerFill"></div>
        </div>
        <div class="q-image">
            <img id="qImage" src="" alt="">
        </div>
        <div class="q-body">
            <div class="q-timer-row">
                <span class="q-timer-badge" id="qTimerNum">30</span>
                <span class="q-qcounter" id="qCounter">Вопрос 1</span>
            </div>
            <div class="q-players-status" id="qPlayersStatus">
                <i class="fas fa-users"></i>
                <span id="qAnsweredCount">0 из 0 ответили</span>
            </div>
            <h3 class="q-text" id="qText">Текст вопроса</h3>
            <div class="segment-group" id="qOptions"></div>
            <button class="q-submit" id="qSubmit" disabled>
                <i class="fas fa-paper-plane"></i> Ответить
            </button>
            <div class="q-mini-leaderboard" id="qMiniLeaderboard"></div>
        </div>
    </div>
    <div class="q-bottom">
        <div class="q-bottom-info">
            <i class="fas fa-hourglass-half"></i>
            <span id="qRemaining">Осталось вопросов: 0</span>
        </div>
        <div class="q-dots" id="qDots"></div>
    </div>
</div>

<div id="qResultView" class="q-result-view">
    <div class="q-result-card">
        <div class="q-result-emoji" id="qResultEmoji">🏆</div>
        <h2 id="qResultTitle">Квиз завершён!</h2>
        <p class="q-result-sub" id="qResultSub">Твой результат</p>
        <div class="q-final-leaderboard" id="qFinalLeaderboard"></div>
        <div class="q-result-actions">
            <button class="q-result-btn primary" id="qResultRetry">
                <i class="fas fa-redo"></i> Играть снова
            </button>
            <button class="q-result-btn" id="qResultBack">
                <i class="fas fa-th-large"></i> К квизам
            </button>
        </div>
    </div>
</div>
