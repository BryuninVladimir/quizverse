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
            themeBtn.addEventListener('click', function () {
                const icon = this.querySelector('i');
                if (icon.classList.contains('fa-moon')) {
                    icon.classList.replace('fa-moon', 'fa-sun');
                } else {
                    icon.classList.replace('fa-sun', 'fa-moon');
                }
            });
        }

        // Создание комнаты
        const createBtn = document.getElementById('createRoomBtn');
        if (createBtn) {
            createBtn.addEventListener('click', async function () {
                const name = window.prompt('Ваше имя в игре:', 'Хост') || 'Хост';
                try {
                    const res = await QuizApi.post('/api/rooms', {
                        quizId: Number(this.dataset.quizId),
                        name: name.trim().slice(0, 20),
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
