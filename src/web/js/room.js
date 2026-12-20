(function () {
    'use strict';
    const cfg = window.RoomConfig;
    if (!cfg) return;

    const $ = function (id) { return document.getElementById(id); };

    let lastVersion = -1;
    let questionKey = '';
    let pollTimer   = null;
    let pollInFlight = false;
    let localDeadline = 0;
    let weAreHost = false;
    let weAreInRoom = false;
    let gameStarted = false;
    let roomState   = null;

    // === Инициализация ===
    init();

    async function init() {
        try {
            const s = await QuizApi.get(cfg.api.state);
            roomState = s;
            weAreInRoom = !!s.you;
            weAreHost = !!(s.you && s.you.isHost);

            if (weAreInRoom) {
                // Уже в комнате — показываем лобби или игру
                $('joinLobbyView').style.display = 'none';
                if (s.status === 'lobby') {
                    $('hostLobbyView').style.display = 'block';
                    setupQr();
                } else {
                    $('hostLobbyView').style.display = 'none';
                    $('lobbyContainer').style.display = 'none';
                    $('gameView').style.display = 'block';
                    gameStarted = true;
                }
                apply(s);
                startPolling();
            } else {
                // Нужно присоединиться
                $('hostLobbyView').style.display = 'none';
                $('joinLobbyView').style.display = 'block';
                $('joinNameStep').style.display = 'block';
                $('joinWaitingView').style.display = 'none';
                bindJoinHandlers();
            }
        } catch (e) {
            // Комната не найдена или что-то ещё — показываем форму join
            $('hostLobbyView').style.display = 'none';
            $('joinLobbyView').style.display = 'block';
            $('joinNameStep').style.display = 'block';
            bindJoinHandlers();
        }
    }

    function bindJoinHandlers() {
        $('joinRoomBtn').addEventListener('click', async function () {
            const input = $('playerNameInput');
            const name = input.value.trim();
            if (!name) { input.focus(); input.style.borderColor = '#ef4444'; return; }
            try {
                await QuizApi.post(cfg.api.join, { name: name });
                weAreInRoom = true;
                $('joinNameStep').style.display = 'none';
                $('joinWaitingView').style.display = 'block';
                startPolling();
            } catch (e) {
                alert(e.message);
            }
        });

        $('cancelJoinBtn').addEventListener('click', function () {
            window.location.href = '/';
        });
    }

    function setupQr() {
        const canvas = $('qrCanvas');
        if (!canvas || typeof QRious === 'undefined') return;
        const url = $('roomLinkInput').value;
        try {
            new QRious({ element: canvas, value: url, size: 280, level: 'H', padding: 14, background: '#ffffff', foreground: '#16131f' });
            canvas.style.display = 'block';
        } catch (e) { /* noop */ }

        const copyBtn = $('copyLinkBtn');
        if (copyBtn) {
            copyBtn.addEventListener('click', function () {
                const inp = $('roomLinkInput');
                inp.select();
                navigator.clipboard.writeText(inp.value).then(function () {
                    copyBtn.innerHTML = '<i class="fas fa-check"></i> Готово';
                    setTimeout(function () {
                        copyBtn.innerHTML = '<i class="fas fa-copy"></i> Копировать';
                    }, 1500);
                });
            });
        }

        const startBtn = $('startMultiQuizBtn');
        if (startBtn) {
            startBtn.addEventListener('click', async function () {
                try { await QuizApi.post(cfg.api.start); }
                catch (e) { alert(e.message); }
            });
        }

        const leaveBtn = $('leaveLobbyBtn');
        if (leaveBtn) {
            leaveBtn.addEventListener('click', function () {
                window.location.href = '/';
            });
        }
    }

    function startPolling() {
        if (pollTimer) return;
        poll();
        pollTimer = setInterval(function () {
            if (document.visibilityState === 'visible') poll();
        }, 1000);
    }

    async function poll() {
        if (pollInFlight) return;
        pollInFlight = true;
        try {
            const s = await QuizApi.get(cfg.api.state);
            if (s.version === lastVersion) return;
            lastVersion = s.version;
            roomState = s;
            apply(s);
        } catch (e) {
            console.warn(e.message);
        } finally {
            pollInFlight = false;
        }
    }

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible' && weAreInRoom) poll();
    });

    function apply(s) {
        renderPlayers(s.players);

        if (s.status === 'lobby') {
            $('hostLobbyView').style.display = 'block';
            $('gameView').style.display = 'none';
            $('playerCount').textContent = s.players.length;
            return;
        }

        // Игра началась
        if (!gameStarted) {
            gameStarted = true;
            $('hostLobbyView').style.display = 'none';
            $('lobbyContainer').style.display = 'none';
            $('gameView').style.display = 'block';
            bindGameHandlers();
        }

        if (s.status === 'finished') {
            clearInterval(pollTimer);
            return showResult(s.players);
        }

        const key = s.index + '-' + (s.revealed ? 'r' : 'q');
        if (key !== questionKey) {
            questionKey = key;
            renderQuestion(s);
        }

        localDeadline = s.deadline || 0;
        tickTimer();

        if (s.revealed) {
            markReveal(s);
        } else {
            $('qAnsweredCount').textContent = s.answeredCount + ' из ' + s.players.length + ' ответили';
            $('qPlayersStatus').classList.remove('all-done');
        }
    }

    function bindGameHandlers() {
        $('qOptions').addEventListener('change', function () {
            $('qSubmit').disabled = false;
        });

        $('qSubmit').addEventListener('click', async function () {
            const checked = document.querySelector('input[name="qopt"]:checked');
            if (!checked) return;
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-check-circle"></i> Ответ отправлен';
            document.querySelectorAll('#qOptions input').forEach(function (i) { i.disabled = true; });
            try { await QuizApi.post(cfg.api.answer, { optionId: Number(checked.value) }); }
            catch (e) { alert(e.message); }
        });

        const techBtn = $('qTechBtn');
        const techMenu = $('qTechMenu');
        if (techBtn && techMenu) {
            techBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                techMenu.classList.toggle('open');
            });
            document.addEventListener('click', function (e) {
                if (!techMenu.contains(e.target) && e.target !== techBtn) {
                    techMenu.classList.remove('open');
                }
            });
        }

        const exitBtn = $('qExitBtn');
        if (exitBtn) {
            exitBtn.addEventListener('click', function () {
                if (confirm('Выйти из комнаты?')) window.location.href = '/';
            });
        }

        const finishBtn = $('qFinishBtn');
        if (finishBtn) {
            finishBtn.addEventListener('click', async function () {
                if (!weAreHost) { alert('Только хост может завершить игру'); return; }
                if (!confirm('Завершить квиз?')) return;
                try { await QuizApi.post(cfg.api.finish); }
                catch (e) { alert(e.message); }
            });
        }
    }

    setInterval(function () { if (localDeadline) tickTimer(); }, 250);

    function tickTimer() {
        const left = Math.max(0, Math.ceil((localDeadline - Date.now()) / 1000));
        const timerNum = $('qTimerNum');
        if (!timerNum) return;
        timerNum.textContent = left;
        timerNum.classList.toggle('warn', left <= 15 && left > 5);
        timerNum.classList.toggle('danger', left <= 5);
        const fill = $('qTimerFill');
        if (fill) fill.style.width = Math.max(0, (left / 30) * 100) + '%';
    }

    function renderQuestion(s) {
        $('qText').textContent = s.question.text;
        $('qImage').onerror = function () { this.src = s.quiz.banner; };
        $('qImage').src = s.question.image || s.quiz.banner;
        $('qCounter').textContent = 'Вопрос ' + (s.index + 1) + ' из ' + s.total;
        $('qRemaining').textContent = s.index + 1 < s.total
            ? 'Осталось вопросов: ' + (s.total - s.index - 1)
            : 'Это последний вопрос!';

        $('qOptions').innerHTML = s.question.options.map(function (o) {
            return '<label class="segment-option">'
                + '<input type="radio" name="qopt" value="' + o.id + '">'
                + '<span class="segment-radio"></span>'
                + '<span class="segment-label">' + escapeHtml(o.text) + '</span>'
                + '</label>';
        }).join('');

        $('qSubmit').disabled = true;
        $('qSubmit').innerHTML = '<i class="fas fa-paper-plane"></i> Ответить';
        $('qSubmit').style.background = '';

        document.documentElement.style.setProperty('--q-theme', s.quiz.themeColor);
        document.documentElement.style.setProperty('--q-theme-glow', s.quiz.themeColor + '80');

        $('qPlayersStatus').style.display = 'flex';
        $('qMiniLeaderboard').style.display = 'none';

        // точки прогресса
        $('qDots').innerHTML = '';
        for (let i = 0; i < s.total; i++) {
            const d = document.createElement('span');
            d.className = 'q-dot';
            if (i < s.index) d.classList.add('done');
            else if (i === s.index) d.classList.add('current');
            $('qDots').appendChild(d);
        }
    }

    function markReveal(s) {
        $('qOptions').querySelectorAll('.segment-option').forEach(function (o) {
            o.classList.add('locked');
            o.querySelector('input').disabled = true;
            if (Number(o.querySelector('input').value) === s.correctOptionId) {
                o.classList.add('correct');
            }
        });
        $('qPlayersStatus').classList.add('all-done');
        $('qAnsweredCount').textContent = 'Все ответили!';

        const sorted = s.players.slice().sort(function (a, b) { return b.score - a.score; });
        $('qMiniLeaderboard').style.display = 'block';
        $('qMiniLeaderboard').innerHTML = '<h4><i class="fas fa-trophy"></i> Рейтинг</h4>'
            + sorted.map(function (p, i) {
                return '<div class="q-lb-row">'
                    + '<span class="q-lb-rank">' + (i + 1) + '</span>'
                    + '<span class="q-lb-name ' + (p.isMe ? 'me' : '') + '">'
                    + escapeHtml(p.name)
                    + (p.isMe ? ' <i class="fas fa-star"></i>' : '')
                    + '</span>'
                    + '<span class="q-lb-score">' + p.score + '</span>'
                    + '</div>';
            }).join('');
    }

    function renderPlayers(players) {
        const ul = $('playersUl') || $('joinPlayersUl');
        if (!ul) return;
        ul.innerHTML = players.map(function (p) {
            return '<li><i class="fas fa-user-circle"></i><span>' + escapeHtml(p.name) + '</span>'
                + (p.isHost ? '<span class="host-tag">Хост</span>'
                    : p.isMe ? '<span class="you-tag">Вы</span>' : '')
                + '</li>';
        }).join('');
    }

    function showResult(players) {
        const sorted = players.slice().sort(function (a, b) { return b.score - a.score; });
        let rank = -1;
        for (let i = 0; i < sorted.length; i++) { if (sorted[i].isMe) { rank = i; break; } }

        $('qMainView').style.display = 'none';
        $('qResultView').style.display = 'block';
        window.scrollTo(0, 0);

        const emojis = ['🏆', '🥈', '🥉'];
        $('qResultEmoji').textContent = emojis[rank] || '🎯';
        $('qResultTitle').textContent = rank === 0 ? 'Вы победили!' : 'Ваше место: ' + (rank + 1);
        $('qResultSub').textContent = '';

        $('qFinalLeaderboard').innerHTML = sorted.map(function (p, i) {
            return '<div class="q-final-row rank-' + (i + 1) + (p.isMe ? ' me' : '') + '">'
                + '<span class="q-final-rank">' + (i + 1) + '</span>'
                + '<span class="q-final-name">' + escapeHtml(p.name)
                + (p.isMe ? ' <span class="me-badge">Вы</span>' : '') + '</span>'
                + '<span class="q-final-score">' + p.score + '</span>'
                + '</div>';
        }).join('');

        $('qResultRetry').style.display = weAreHost ? '' : 'none';
        $('qResultRetry').onclick = function () { window.location.reload(); };
        $('qResultBack').onclick = function () { window.location.href = '/'; };
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
        });
    }
})();
