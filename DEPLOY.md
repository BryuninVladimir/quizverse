# Автоматический деплой

Пуш в `master` запускает GitHub Actions: workflow подключается к VPS, передаёт отслеживаемые Git файлы в `/opt/quizverse`, пересобирает и запускает Compose, устанавливает зависимости Composer, применяет новые Yii-миграции и проверяет HTTP-ответ сайта на порту 8080. Локальный `.env`, `vendor`, runtime и загруженные assets на VPS сохраняются.

## Первичная настройка

1. Добавьте публичный ключ деплоя в `/root/.ssh/authorized_keys` на VPS. Публичный ключ лежит локально в `.deploy/github_actions_ed25519.pub`.
2. В приватном GitHub-репозитории откройте **Settings → Secrets and variables → Actions → New repository secret**.
3. Создайте secret с именем `VPS_SSH_KEY`. В значение вставьте всё содержимое локального файла `.deploy/github_actions_ed25519` (приватный ключ). Не добавляйте этот файл в Git.
4. Откройте **Actions** в репозитории и убедитесь, что workflow **Deploy QuizVerse** включён.

Публичный host key VPS закреплён в workflow, поэтому SSH проверяет сервер при подключении. Для ручного запуска выберите **Actions → Deploy QuizVerse → Run workflow**.

## Доступ участнику

1. Попросите у человека его GitHub username.
2. В репозитории откройте **Settings → Collaborators → Add people**, найдите username и отправьте приглашение. Человек должен принять приглашение.
3. Участник клонирует репозиторий под своей GitHub-учётной записью:

   ```sh
   git clone https://github.com/BryuninVladimir/quizverse.git
   cd quizverse
   git switch -c codex/короткое-имя-задачи
   ```

4. Он работает локально, коммитит изменения в своей ветке и отправляет её:

   ```sh
   git add .
   git commit -m "Кратко описать изменения"
   git push -u origin codex/короткое-имя-задачи
   ```

5. На GitHub он создаёт **Pull request** из своей ветки в `master`. Ты смотришь изменения и нажимаешь **Merge pull request**.
6. После попадания изменений в `master` GitHub Actions автоматически деплоит их на VPS. Push в рабочую ветку сам по себе сайт не обновляет; PR также не запускает деплой до слияния.

Если хочешь, чтобы изменения попадали в `master` только после проверки, попроси участника всегда работать через ветку и PR. Не передавай ему пароль VPS, приватный SSH-ключ деплоя или секрет `VPS_SSH_KEY`: workflow использует secret, сохранённый в настройках репозитория.

## Локальный запуск на macOS

Нужны Git и Docker Desktop для Mac. После установки Docker Desktop дождитесь, пока он запустится.

1. Склонируйте репозиторий и перейдите в каталог:

   ```sh
   git clone https://github.com/BryuninVladimir/quizverse.git
   cd quizverse
   ```

2. Создайте локальный `.env` и задайте свои пароли MySQL:

   ```sh
   cp .env.example .env
   ```

   Откройте `.env` в редакторе и замените оба `replace-with-...` значения на разные длинные пароли. Файл `.env` не отправляется в Git.

3. Соберите и запустите базу и приложение. Caddy здесь не запускается: локальная версия доступна по HTTP на порту 8080.

   ```sh
   docker compose up -d --build nginx php db
   docker compose exec php composer install --prefer-dist --no-interaction
   docker compose exec php php yii migrate --interactive=0
   ```

4. Откройте [http://localhost:8080](http://localhost:8080).

Чтобы остановить локальные контейнеры, выполните `docker compose down`. Данные локальной базы хранятся в Docker volume и сохраняются после обычной остановки.

## Проверка деплоя

Каждый push или merge в `master` запускает workflow **Deploy QuizVerse**. Его статус и лог доступны во вкладке **Actions** репозитория. Если job завершился ошибкой, открой упавший шаг и смотри его лог; сайт может остаться на предыдущем состоянии.
