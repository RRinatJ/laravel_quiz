# laravel_quiz

`laravel_quiz` is a web application for creating and playing quizzes, built with Laravel 12 and Vue 3 (Inertia).

> [!CAUTION]
> Project is in a development preview.

## Features

- Admin dashboard for quizzes, questions, answers, tags and articles
- Gameplay with hints, 50/50, skip, audio questions, images and likes
- Popular-quiz and question reports
- Optional integrations: AI-generated questions (Gemini via Prism), TMDB image search, and playing quizzes in Telegram chat
- Authentication, registration and two-factor authentication (Fortify)

## Requirements

| Requirement | Version / notes |
| --- | --- |
| PHP | 8.2+ (CI uses 8.4); `pdo_sqlite` for the default database |
| Composer | 2.x |
| Node.js | 22.23.5 (pinned in `.nvmrc`; Vite 8 requires 20.19+ or 22.12+, and Inertia SSR requires 22+) |
| External accounts (optional) | Google Gemini, TMDB, Telegram Bot |

## Installation

1. Clone the repository (or fork it) and enter the directory:

   ```bash
   git clone https://github.com/RRinatJ/laravel_quiz.git
   cd laravel_quiz
   ```

2. Install PHP and JavaScript dependencies:

   ```bash
   composer install
   npm ci
   ```

   `npm install` also works; `npm ci` uses `package-lock.json` for reproducible installs.

3. Create your environment file:

   ```powershell
   # Windows (PowerShell)
   Copy-Item .env.example .env
   ```

   ```bash
   # macOS / Linux
   cp .env.example .env
   ```

   The defaults use SQLite; see [Configuration](#configuration) for optional services.

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Create the SQLite database file (it is gitignored, so a fresh checkout will not have it):

   ```powershell
   # Windows (PowerShell)
   New-Item -ItemType File -Force database\database.sqlite
   ```

   ```bash
   # macOS / Linux
   touch database/database.sqlite
   ```

6. Create the tables and the public storage link:

   ```bash
   php artisan migrate
   php artisan storage:link
   ```

   The migrations also create the sessions, cache and jobs tables used by the default `.env`. The storage link is required so uploaded question/answer images and audio are served from `/storage`.

7. Create an admin account (interactive prompts; the account is assigned the `ADMIN` role):

   ```bash
   php artisan app:create-admin
   ```

   Admin access is required to manage quizzes, questions, tags, articles and reports. New users registered through the site get the `PLAYER` role. `php artisan db:seed` is not part of the normal setup; its demo user has two-factor authentication preconfigured and no usable recovery codes.

8. Start the app. Either run everything with one command:

   ```bash
   composer dev
   ```

   This starts `php artisan serve`, `php artisan queue:listen` and `npm run dev` together. The queue worker is included by the starter-kit script; the current app handles its work synchronously, so it is not required for the core flows.

   Or start the two required processes in separate terminals:

   ```bash
   php artisan serve     # http://localhost:8000
   npm run dev           # Vite dev server for assets
   ```

9. Open <http://localhost:8000> and sign in with the admin account.

## Configuration

Key variables in `.env` (all integrations are optional):

| Variable | Purpose |
| --- | --- |
| `APP_NAME` | Application name shown in the UI. |
| `APP_URL` | Public/local URL. Question and answer image/audio URLs are built from it, so use `http://localhost:8000` when using `php artisan serve`. |
| `DB_CONNECTION`, `DB_*` | Defaults to SQLite (`database/database.sqlite`). Change these (and create the database) to use another driver. |
| `GEMINI_API_KEY`, `GEMINI_MODEL` | AI question generation in the question form. `GEMINI_MODEL` defaults to `gemini-2.0-flash`. Without a key, generation requests fail. |
| `TMDB_API_KEY` | TMDB image search when attaching images to questions/answers. |
| `TELEGRAM_BOT_TOKEN`, `TELEGRAM_WEBHOOK_URL` | Telegram bot. `TELEGRAM_WEBHOOK_URL` must be a publicly reachable HTTPS URL ending in `/telegram/webhook`. |
| `TELEGRAM_CERTIFICATE_PATH` | Optional path to a self-signed certificate for the Telegram webhook (set in `config/telegram.php`). |

After setting the Telegram variables, register the webhook with Telegram and optionally check its status:

```bash
php artisan telegram:webhook --setup
php artisan telegram:webhook --info
```

The webhook route is exempt from CSRF protection in `bootstrap/app.php`. Only quizzes that are active and marked for Telegram appear in the bot.

## Everyday commands

| Command | Description |
| --- | --- |
| `composer dev` | Run web server, queue listener and Vite together. |
| `php artisan serve` / `npm run dev` | Run the web server / asset server separately. |
| `npm run build` | Build production assets. |
| `php artisan app:create-admin` | Create an admin user interactively. |
| `php artisan app:update-user-role` | Change an existing user's role. |
| `php artisan telegram:webhook --setup` | Register the configured Telegram webhook. |

## Tests and code quality

```bash
composer test                  # clears config and runs the Pest test suite
vendor/bin/pest                # run the suite directly
vendor/bin/pint                # format PHP code
npm run format:check           # check Vue/TS formatting with Prettier
npm run lint                   # lint frontend code with ESLint
vendor/bin/phpstan analyse     # Larastan at max level (baseline in phpstan-baseline.neon)
vendor/bin/rector process --dry-run  # preview Rector changes
```

Tests use an in-memory SQLite database (see `phpunit.xml`), so no application database or API keys are needed. CI runs the build, `composer test`, Pint, Prettier and ESLint on pushes and pull requests to `main`/`develop`.

## Troubleshooting

- **Uploaded images or audio return 404:** run `php artisan storage:link` and make sure `APP_URL` matches the URL you use to open the app.
- **Migration fails with "database does not exist":** create `database/database.sqlite` (step 5 above).
- **AI question generation fails:** check `GEMINI_API_KEY` and `GEMINI_MODEL`, then run `php artisan config:clear`.
- **Telegram bot does not respond:** confirm the webhook URL is public HTTPS, run `php artisan telegram:webhook --info`, and check `storage/logs/laravel.log`. The webhook handler logs errors there as `Telegram webhook error`.
- **Vite fails to start:** check `node -v` against `.nvmrc` (20.19.0) and reinstall dependencies with `npm ci`.

## UI

Screenshots are stored in this repository under `storage/assets/`.

### User Page

#### Main Page

![Main Page](https://raw.githubusercontent.com/RRinatJ/laravel_quiz/main/storage/assets/main.JPG)

#### Question Page

![Question Page](https://raw.githubusercontent.com/RRinatJ/laravel_quiz/main/storage/assets/quiz_question.JPG)

![Question Page with image](https://raw.githubusercontent.com/RRinatJ/laravel_quiz/main/storage/assets/quiz_question_image.JPG)

#### Dashboard

![User Dashboard](https://raw.githubusercontent.com/RRinatJ/laravel_quiz/main/storage/assets/user_dashboard.JPG)

### Admin Page

#### Dashboard

![Admin Dashboard](https://raw.githubusercontent.com/RRinatJ/laravel_quiz/main/storage/assets/admin_dashboard.JPG)

#### Quiz List

![Quiz List](https://raw.githubusercontent.com/RRinatJ/laravel_quiz/main/storage/assets/admin_quiz_list.JPG)

#### Quiz Form

![Quiz Form](https://raw.githubusercontent.com/RRinatJ/laravel_quiz/main/storage/assets/admin_quiz_form.JPG)

#### Question List

![Question List](https://raw.githubusercontent.com/RRinatJ/laravel_quiz/main/storage/assets/admin_question_list.JPG)

#### Question Form

![Question Form](https://raw.githubusercontent.com/RRinatJ/laravel_quiz/main/storage/assets/admin_question_form.JPG)

#### Reports

![Popular Quizzes Report](https://raw.githubusercontent.com/RRinatJ/laravel_quiz/main/storage/assets/admin_report_popular_quizzes.JPG)

![Questions Report](https://raw.githubusercontent.com/RRinatJ/laravel_quiz/main/storage/assets/admin_questions_report.JPG)

## Roadmap

- ~~Hints~~
- ~~Audio questions~~
- ~~Reports~~
- ~~Support for the Telegram app. Play quizzes in Telegram chat.~~
- ~~Generate questions or answers using AI~~ (Gemini - prism-php/prism)
- ~~TMDB api images for questions, answers~~
- ~~Likes~~

## License

[MIT](LICENSE)
