(function () {
    'use strict';
    const cfg = window.QuizConfig;
    if (!cfg) return;

    const $ = function (id) { return document.getElementById(id); };
    const el = {
        title:    $('qTitle'),
        image:    $('qImage'),
        text:     $('qText'),
        options:  $('qOptions'),
        submit:   $('qSubmit'),
        timerNum: $('qTimerNum'),
        timerFill:$('qTimerFill'),
        counter:  $('qCounter'),
        remaining:$('qRemaining'),
        dots:     $('qDots'),
        main:     $('qMainView'),
        result:   $('qResultView'),
    };

    let attemptId = null;
    let index = 0;
    let locked = true;
    let timerId = null;
    let deadline = 0;

    el.title.textContent = cfg.quiz.title;

    let questions = [];
    let TOTAL = 0;
    let TIME = cfg.questionTime || 30;

    QuizApi.post(cfg.api.start, {
        quizId: cfg.quizId,
        questionCount: cfg.questionCount,
        questionTime: cfg.questionTime,
        difficulties: cfg.difficulties,
    })
        .then(function (data) {
            attemptId = data.attemptId;
            questions = data.questions || [];
            TOTAL = questions.length;
            TIME = data.questionTime || TIME;
            if (!TOTAL) throw new Error('В квизе нет подходящих вопросов');
            el.title.textContent = data.quiz.title;
            el.dots.innerHTML = questions.map(function () { return '<span class="q-dot"></span>'; }).join('');
            render(0);
        })
        .catch(function (e) { alert(e.message); });

    function render(i) {
        index = i;
        locked = false;
        const q = questions[i];

        el.image.onerror = function () { el.image.src = cfg.quiz.banner; };
        el.image.src = q.image || cfg.quiz.banner;
        el.text.textContent = q.text;
        el.counter.textContent = 'Вопрос ' + (i + 1) + ' из ' + TOTAL;
        el.remaining.textContent = i + 1 < TOTAL
            ? 'Осталось вопросов: ' + (TOTAL - i - 1)
            : 'Это последний вопрос!';

        el.options.innerHTML = q.options.map(function (o) {
            return '<label class="segment-option">'
                + '<input type="radio" name="qopt" value="' + o.id + '">'
                + '<span class="segment-radio"></span>'
                + '<span class="segment-label">' + escapeHtml(o.text) + '</span>'
                + '</label>';
        }).join('');

        el.submit.disabled = true;
        el.submit.innerHTML = '<i class="fas fa-paper-plane"></i> Ответить';
        el.submit.style.background = '';

        el.dots.querySelectorAll('.q-dot').forEach(function (d, k) {
            d.classList.toggle('done', k < i);
            d.classList.toggle('current', k === i);
        });

        startTimer();
    }

    function startTimer() {
        clearInterval(timerId);
        deadline = Date.now() + TIME * 1000;

        el.timerFill.style.transition = 'none';
        el.timerFill.style.width = '100%';
        void el.timerFill.offsetHeight;
        el.timerFill.style.transition = 'width ' + TIME + 's linear';
        el.timerFill.style.width = '0%';

        timerId = setInterval(function () {
            const left = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
            el.timerNum.textContent = left;
            el.timerNum.classList.toggle('warn', left <= 15 && left > 5);
            el.timerNum.classList.toggle('danger', left <= 5);
            if (left <= 0) { clearInterval(timerId); submit(); }
        }, 250);
    }

    el.options.addEventListener('change', function () {
        if (!locked) el.submit.disabled = false;
    });

    el.submit.addEventListener('click', submit);

    async function submit() {
        if (locked) return;
        locked = true;
        clearInterval(timerId);
        el.timerFill.style.transition = 'none';
        el.timerFill.style.width = '0%';

        const checked = document.querySelector('input[name="qopt"]:checked');
        const optionId = checked ? Number(checked.value) : null;

        el.options.querySelectorAll('.segment-option').forEach(function (o) {
            o.classList.add('locked');
            o.querySelector('input').disabled = true;
        });
        el.submit.disabled = true;

        if (optionId === null) {
            el.submit.innerHTML = '<i class="fas fa-hourglass-end"></i> Время вышло';
        }

        try {
            const url = cfg.api.answer.replace('__ID__', attemptId);
            const res = await QuizApi.post(url, {
                questionId: questions[index].id,
                optionId: optionId,
            });

            el.options.querySelectorAll('.segment-option').forEach(function (o) {
                const id = Number(o.querySelector('input').value);
                if (id === res.correctOptionId) o.classList.add('correct');
                if (id === optionId && id !== res.correctOptionId) o.classList.add('wrong');
            });

            if (optionId !== null) {
                el.submit.innerHTML = res.correct
                    ? '<i class="fas fa-check"></i> Верно!'
                    : '<i class="fas fa-times"></i> Неверно';
                el.submit.style.background = res.correct
                    ? 'linear-gradient(135deg,#16a34a,#22c55e)'
                    : 'linear-gradient(135deg,#dc2626,#ef4444)';
            }
        } catch (e) {
            console.error(e);
        }

        setTimeout(function () {
            if (index + 1 < TOTAL) render(index + 1);
            else finish();
        }, 1300);
    }

    async function finish() {
        const url = cfg.api.finish.replace('__ID__', attemptId);
        const res = await QuizApi.post(url);
        el.main.style.display = 'none';
        el.result.style.display = 'block';
        window.scrollTo(0, 0);

        const percent = res.percent;
        let emoji, title;
        if (percent >= 90)      { emoji = '🏆'; title = 'Блестяще!'; }
        else if (percent >= 70) { emoji = '🎉'; title = 'Отличный результат!'; }
        else if (percent >= 50) { emoji = '👍'; title = 'Неплохо!'; }
        else                    { emoji = '📚'; title = 'Можно лучше!'; }

        document.getElementById('qResultEmoji').textContent = emoji;
        document.getElementById('qResultTitle').textContent = title;
        document.getElementById('qResultSub').textContent =
            res.score + ' из ' + res.total + ' правильных (' + percent + '%)';

        document.getElementById('qResultRetry').onclick = function () { window.location.reload(); };
        document.getElementById('qResultBack').onclick = function () { window.location.href = '/'; };
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
        });
    }
})();
