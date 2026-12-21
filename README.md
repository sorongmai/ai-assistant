# AI Smart Assistant Web Application

A medium-level Laravel + MySQL + Bootstrap 5 midterm project starter.

## Features
- Register, login, logout
- AI chat with saved conversations and message history
- Text summarization
- Dashboard and chat history
- Google AI Studio (Gemini API) integration (the API key stays on the server)

## Requirements
- PHP 8.2+
- Composer
- MySQL 8+
- Node.js / npm (optional if you later compile assets)
- A Google AI Studio API key (create one at https://aistudio.google.com/apikey)

## 1. Create the Laravel project

```bash
composer create-project laravel/laravel ai-smart-assistant
cd ai-smart-assistant
```

Copy the contents of this starter package into the Laravel project, keeping the same folder structure. Allow files to merge.

## 2. Configure the database and Gemini API

Create a database named `ai_smart_assistant`, then update `.env`:

```env
APP_NAME="AI Smart Assistant"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_smart_assistant
DB_USERNAME=root
DB_PASSWORD=

GEMINI_API_KEY=your_google_ai_studio_api_key
GEMINI_MODEL=gemini-2.5-flash
GEMINI_API_BASE_URL=https://generativelanguage.googleapis.com/v1beta
```

Do not commit `.env` or expose the API key in JavaScript or Blade templates.

## 3. Install and run

```bash
php artisan key:generate
php artisan migrate
php artisan serve
```

Open `http://127.0.0.1:8000`.

The starter uses Laravel's built-in session authentication with custom Bootstrap login/register pages. The first user can register through `/register`.

## 4. Google AI Studio (Gemini API) configuration

The app sends requests from Laravel's backend (`app/Services/AiService.php`) to the Gemini `generateContent` endpoint using the `x-goog-api-key` header.

To finish setup, merge the `'gemini'` entry from `config/services.php.snippet` into `config/services.php`, then paste your key from https://aistudio.google.com/apikey into `GEMINI_API_KEY` in `.env`. Never place the secret key in frontend code.

## 5. Main routes

| Method | URL | Purpose |
|---|---|---|
| GET | `/` | Redirect to dashboard or login |
| GET | `/register` | Registration form |
| POST | `/register` | Create account |
| GET | `/login` | Login form |
| POST | `/login` | Authenticate |
| POST | `/logout` | Logout |
| GET | `/dashboard` | Dashboard |
| GET | `/chat` | Chat list |
| POST | `/chat` | Create chat |
| GET | `/chat/{chat}` | Open chat |
| POST | `/chat/{chat}/messages` | Send message to AI |
| GET | `/summarizer` | Summarizer page |
| POST | `/summarizer` | Summarize text |

## 6. Database design

- `users` 1 --- many `chats`
- `chats` 1 --- many `messages`
- `users` 1 --- many `summaries`

The standard Laravel `users` table is retained. The supplied migrations create the other three tables.

## 7. Suggested implementation / demo sequence

1. Register a new account.
2. Sign in and show the dashboard.
3. Create a chat and ask a question.
4. Refresh the page and show that the conversation is saved.
5. Paste a paragraph into Summarizer.
6. Show the related rows in MySQL.

## 8. Important academic notes

- This is a starter implementation to build and test locally, not a hosted production service.
- AI output can be inaccurate. Display a reminder that users should verify important information.
- Add moderation, privacy policy, backups, and stronger operational monitoring before public deployment.
- Keep the API key private and set usage limits in Google AI Studio.

## 9. Folder map

```text
app/
  Http/Controllers/
    AuthController.php
    ChatController.php
    DashboardController.php
    SummarizerController.php
  Models/
    Chat.php
    Message.php
    Summary.php
  Services/AiService.php
database/migrations/
  ...create_chats_table.php
  ...create_messages_table.php
  ...create_summaries_table.php
resources/views/
  layouts/app.blade.php
  auth/login.blade.php
  auth/register.blade.php
  dashboard.blade.php
  chat/index.blade.php
  chat/show.blade.php
  tools/summarizer.blade.php
routes/web.php
```
