# Konecta

Konecta is a small web application built as a technical exercise. It provides user registration, login, a protected dashboard, and an asynchronous welcome email. The code separates HTTP concerns, application logic, and background processing while keeping local setup lightweight.

## Technology stack

| Technology | Version used | Purpose |
| --- | --- | --- |
| PHP | Tested with 8.2.3 | Backend runtime |
| Laravel | 12.77.0 | Backend framework |
| Livewire | 4.4.13 | Interactive dashboard |
| Tailwind CSS | 4.3.5 | Responsive styling |
| Vite | 7.3.8 | Frontend development server and asset bundler |
| SQLite | — | Local database |
| PHPUnit | 11.5.58 | Automated tests |
| Node.js | 24.22.1 tested; compatible with Vite 7 | Frontend tooling |
| Composer | 2.x | PHP dependencies and project scripts |

Composer and npm package versions are recorded in `composer.lock` and `package-lock.json`, `composer install` and `npm ci` install the locked versions.

## Prerequisites

- PHP 8.2 or newer, with PDO SQLite enabled.
- Composer 2.x.
- Node.js compatible with Vite 7 and npm.
- Git.

No separate database server is required: SQLite stores the local database in a file.

## Clone and install

```bash
git clone https://github.com/PerezRaul/konecta-test.git
cd konecta-test

composer install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate

npm ci
npm run build
```

If `database/database.sqlite` already exists, `touch` preserves its contents.

Check the local settings in `.env`:

```dotenv
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
QUEUE_CONNECTION=database
SESSION_DRIVER=database
CACHE_STORE=database
MAIL_MAILER=log
```

The example environment already configures SQLite, a database-backed queue, and the log mailer. Set `APP_URL` to `http://127.0.0.1:8000` when using Laravel's local development server.

## Run locally

```bash
composer run dev
```

The Composer `dev` script uses `concurrently` to start these processes:

- `php artisan serve`: Laravel's HTTP server.
- `php artisan queue:listen`: a queue listener for background jobs.
- `php artisan pail`: a log viewer.
- `npm run dev`: Vite's development server.

Open <http://127.0.0.1:8000> to register, inspect the welcome email log, and sign in to the dashboard. Press `Ctrl+C` to stop all processes.

## Welcome email

The local environment uses `MAIL_MAILER=log`, so Laravel renders and logs the email but does not deliver it to a real inbox. The database queue uses SQLite through `QUEUE_CONNECTION=database`.

1. Make sure a queue worker is running (`composer run dev` starts one).
2. Register a user with a valid email address.
3. Check `storage/logs/laravel.log` or the Pail output.

To follow the log directly:

```bash
storage/logs/laravel.log
```

Without a worker, queued jobs remain in the `jobs` table. Inspect failed jobs with `php artisan queue:failed`.

## Architecture and request flow

The application separates HTTP input, application logic, and asynchronous email delivery:

- **Form Requests** (`app/Http/Requests/Auth`): validate and normalize registration and login input.
- **Controllers** (`app/Http/Controllers/Auth`): coordinate HTTP requests, authentication, and redirects.
- **Action** (`app/Actions/Auth/RegisterUserAction.php`): creates the user within a database transaction.
- **Event** (`app/Events/UserRegistered.php`): represents a completed registration and is dispatched after the transaction commits.
- **Listener** (`app/Listeners/QueueWelcomeEmail.php`): reacts to the event and queues the Job.
- **Job** (`app/Jobs/SendWelcomeEmailJob.php`): sends the email outside the web request and defines retry behavior.
- **Mailable** (`app/Mail/WelcomeMail.php`): defines the email subject and content.
- **Livewire** (`app/Livewire/Dashboard.php`): renders the authenticated dashboard.
- **Blade and Tailwind** (`resources/views`): render the forms, dashboard, and email template.

Welcome email flow:

```text
Registration HTTP request
  -> RegisterUserRequest
  -> RegisteredUserController
  -> RegisterUserAction
  -> UserRegistered (after commit)
  -> QueueWelcomeEmail
  -> SendWelcomeEmailJob (database queue)
  -> WelcomeMail
```

Login regenerates the session identifier after authentication. Logout invalidates the session and regenerates the CSRF token. The login endpoint is rate-limited.

## Tests

Run the test suite with:

```bash
composer test
```

Alternatively, run `php artisan test`. PHPUnit uses in-memory SQLite, a synchronous queue, and a test mailer, so the suite does not require SMTP or an external queue worker.

The tests cover:

- Successful registration, email normalization and uniqueness, and welcome Job dispatch.
- Registration validation and duplicate email rejection.
- Successful and failed login, authentication forms, and logout.
- Dashboard authentication and Livewire rendering.
- Welcome Mailable delivery by the Job.
- The home page redirect.

## Why use `composer run dev` instead of Docker or Laravel Sail?

For this technical exercise, the goal is to make the project easy for reviewers to clone and run. It uses a local SQLite file and needs no external database or other infrastructure services. Requiring Docker, a Compose setup, and container volumes would add setup steps without providing a benefit for this scope.

`composer run dev` uses the project's existing Composer script to start Laravel, the queue listener, Pail, and Vite together. A reviewer with PHP, Composer, and Node.js can run the full application without installing or starting the Docker daemon. Laravel Sail is present as a development dependency inherited from the Laravel project skeleton, but this project does not require it.

This is a convenience for local development and review, not a production process manager. The script uses `queue:listen` because it is convenient during development: it reloads the application between jobs, so code changes are picked up without manually restarting the listener. That convenience has extra overhead.

## Production considerations

For production, use `php artisan queue:work` rather than `queue:listen`. `queue:work` is a long-running worker that keeps the application loaded and processes jobs in a loop, making it more efficient for sustained workloads. Run it under a process manager such as Supervisor or systemd so it starts on deployment and is restarted if it exits. After deploying code changes, restart workers gracefully with `php artisan queue:restart`.

A production setup should also:

- Build frontend assets with `npm run build`.
- Configure a real email provider and keep credentials in the deployment's secret store.
- Use a production-appropriate database and queue backend. SQLite is appropriate for this self-contained exercise, but a managed database and Redis or a cloud queue service are more suitable for concurrent production workloads.
- Monitor worker health, retries, and failed jobs; consider Laravel Horizon when using Redis queues.
- Keep web and queue processes independently manageable and scalable.

Docker containers are a reasonable choice when the team or hosting platform benefits from consistent, reproducible runtime images. An orchestrator such as Kubernetes can run web and queue workers as separate workloads and scale them independently, but it introduces operational complexity and is not justified for this small local exercise. The deployment approach should match the application's scale and the team's infrastructure rather than being added by default.
