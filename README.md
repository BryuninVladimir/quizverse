# QuizVerse

QuizVerse is a Yii 2 quiz application.

## Run locally with Docker

1. Copy `.env.example` to `.env` and set unique local MySQL passwords.
2. Start the application services:

   ```sh
   docker compose up -d --build nginx php db
   docker compose exec php composer install --prefer-dist --no-interaction
   docker compose exec php php yii migrate --interactive=0
   ```

3. Open [http://localhost:8080](http://localhost:8080).

For deployment details and the full local setup guide, see [DEPLOY.md](DEPLOY.md).
