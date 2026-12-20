(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        // Случайный квиз
        const randomBtn = document.getElementById('randomQuizBtn');
        if (randomBtn) {
            randomBtn.addEventListener('click', function () {
                window.location.href = this.dataset.url;
            });
        }

        // Тема
        const themeBtn = document.getElementById('themeToggle');
        if (themeBtn) {
            const root = document.documentElement;
            const icon = themeBtn.querySelector('i');
            const applyTheme = function (theme) {
                const isLight = theme === 'light';
                root.dataset.theme = isLight ? 'light' : 'dark';
                themeBtn.setAttribute('aria-label', isLight ? 'Включить тёмную тему' : 'Включить светлую тему');
                themeBtn.title = isLight ? 'Тёмная тема' : 'Светлая тема';
                icon.className = 'fas ' + (isLight ? 'fa-moon' : 'fa-sun');
            };

            applyTheme(root.dataset.theme || 'dark');
            themeBtn.addEventListener('click', function () {
                const nextTheme = root.dataset.theme === 'light' ? 'dark' : 'light';
                applyTheme(nextTheme);
                try { localStorage.setItem('quizverse-theme', nextTheme); } catch (e) { /* storage may be disabled */ }
            });
        }

        // Поиск по квизам на главной
        const searchInput = document.getElementById('headerSearch');
        const quizCards = Array.from(document.querySelectorAll('#quizGrid .quiz-card'));
        const searchEmpty = document.getElementById('quizSearchEmpty');
        if (searchInput && quizCards.length) {
            const filterQuizzes = function () {
                const query = searchInput.value.trim().toLocaleLowerCase('ru-RU');
                let visibleCount = 0;
                quizCards.forEach(function (card) {
                    const match = !query || (card.dataset.search || '').includes(query);
                    card.classList.toggle('is-filtered-out', !match);
                    if (match) visibleCount++;
                });
                if (searchEmpty) searchEmpty.hidden = visibleCount > 0;
            };
            searchInput.addEventListener('input', filterQuizzes);
        }

        // Меню на узких экранах
        const mobileNavToggle = document.getElementById('mobileNavToggle');
        const mainNav = document.getElementById('mainNav');
        if (mobileNavToggle && mainNav) {
            const closeMenu = function () {
                mainNav.classList.remove('is-open');
                mobileNavToggle.setAttribute('aria-expanded', 'false');
                mobileNavToggle.setAttribute('aria-label', 'Открыть меню');
                mobileNavToggle.querySelector('i').className = 'fas fa-bars';
            };
            mobileNavToggle.addEventListener('click', function () {
                const isOpen = mainNav.classList.toggle('is-open');
                mobileNavToggle.setAttribute('aria-expanded', String(isOpen));
                mobileNavToggle.setAttribute('aria-label', isOpen ? 'Закрыть меню' : 'Открыть меню');
                mobileNavToggle.querySelector('i').className = 'fas ' + (isOpen ? 'fa-xmark' : 'fa-bars');
            });
            mainNav.querySelectorAll('a').forEach(function (link) { link.addEventListener('click', closeMenu); });
            document.addEventListener('click', function (event) {
                if (!mainNav.contains(event.target) && !mobileNavToggle.contains(event.target)) closeMenu();
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeMenu();
            });
            window.addEventListener('resize', function () {
                if (window.innerWidth > 900) closeMenu();
            });
        }

        // Создание комнаты
        const createBtn = document.getElementById('createRoomBtn');
        if (createBtn) {
            createBtn.addEventListener('click', async function () {
                const name = window.prompt('Ваше имя в игре:', 'Хост') || 'Хост';
                const form = document.getElementById('quizPlayForm');
                const formData = form ? new FormData(form) : null;
                try {
                    const res = await QuizApi.post('/api/rooms', {
                        quizId: Number(this.dataset.quizId),
                        name: name.trim().slice(0, 20),
                        questionCount: formData ? Number(formData.get('count')) : undefined,
                        questionTime: formData ? Number(formData.get('time')) : undefined,
                        difficulties: formData ? formData.getAll('difficulty[]') : undefined,
                    });
                    window.location.href = res.url;
                } catch (e) {
                    alert(e.message);
                }
            });
        }

      const userMenu = document.getElementById('userMenu');
      const userMenuBtn = document.getElementById('userMenuBtn');

      if (userMenu && userMenuBtn) {
        userMenuBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          userMenu.classList.toggle('open');
        });

        document.addEventListener('click', function (e) {
          if (!userMenu.contains(e.target)) {
            userMenu.classList.remove('open');
          }
        });

        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape') {
            userMenu.classList.remove('open');
          }
        });
      }
    });
})();
