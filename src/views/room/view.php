<?php

/** @var yii\web\View $this */
/** @var app\models\QuizRoom $room */

use app\assets\QuizAsset;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;

QuizAsset::register($this);
$this->title = 'Комната ' . $room->code . ' — ' . $room->quiz->title;

$this->registerJs(
    'window.RoomConfig = ' . Json::htmlEncode([
        'code'   => $room->code,
        'quizId' => (int) $room->quiz_id,
        'api'    => [
            'state'  => Url::to(['/api/room/state',  'code' => $room->code]),
            'join'   => Url::to(['/api/room/join',   'code' => $room->code]),
            'start'  => Url::to(['/api/room/start',  'code' => $room->code]),
            'answer' => Url::to(['/api/room/answer', 'code' => $room->code]),
            'finish' => Url::to(['/api/room/finish', 'code' => $room->code]),
        ],
    ]) . ';',
    View::POS_HEAD
);
?>
<div class="lobby-page-open">
    <div class="lobby-container" id="lobbyContainer">
        <div id="hostLobbyView" style="display:none">
            <h2>Комната создана 🎉</h2>
            <p>Поделитесь ссылкой или покажите QR-код друзьям</p>
            <div class="room-code-display">
                <span>Код комнаты</span>
                <strong id="roomCodeText"><?= Html::encode($room->code) ?></strong>
            </div>
            <canvas id="qrCanvas" role="img" aria-label="QR-код для входа в комнату" style="display:none"></canvas>
            <div class="room-link-row">
                <input id="roomLinkInput" readonly value="<?= Html::encode(Url::to(['/room/view', 'code' => $room->code], 'https')) ?>">
                <button id="copyLinkBtn"><i class="fas fa-copy"></i> Копировать</button>
            </div>
            <div class="players-list">
                <h4><i class="fas fa-users"></i> Игроки (<span id="playerCount">0</span>)</h4>
                <ul id="playersUl"></ul>
            </div>
            <div class="lobby-buttons">
                <button class="start-quiz-btn" id="startMultiQuizBtn">
                    <i class="fas fa-play"></i> Начать игру
                </button>
                <button class="back-button" id="leaveLobbyBtn">
                    <i class="fas fa-arrow-left"></i> Выйти из комнаты
                </button>
            </div>
        </div>

        <div id="joinLobbyView" style="display:none">
            <h2>Присоединиться к игре</h2>
            <p>Комната: <strong><?= Html::encode($room->code) ?></strong></p>
            <div id="joinNameStep">
                <input type="text" class="join-name-input" id="playerNameInput"
                       placeholder="Введите ваше имя" maxlength="20">
                <button class="start-quiz-btn" id="joinRoomBtn">
                    <i class="fas fa-sign-in-alt"></i> Войти в комнату
                </button>
            </div>
            <div id="joinWaitingView" style="display:none">
                <div class="waiting-indicator">
                    <div class="spinner"></div>
                    <p style="color: var(--text-secondary); font-size: 0.92rem;">Ожидание начала игры...</p>
                </div>
                <div class="players-list">
                    <h4><i class="fas fa-users"></i> Игроки (<span id="joinPlayerCount">0</span>)</h4>
                    <ul id="joinPlayersUl"></ul>
                </div>
            </div>
            <button class="back-button" id="cancelJoinBtn" style="margin-top:1rem">
                <i class="fas fa-arrow-left"></i> Отмена
            </button>
        </div>
    </div>

    <div class="q-container" id="gameView" style="display:none">
        <?= $this->render('//partials/_quiz-shell', [
            'themeColor' => $room->quiz->theme_color,
            'title'      => $room->quiz->title,
        ]) ?>
    </div>
</div>
