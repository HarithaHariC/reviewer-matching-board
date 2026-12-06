# Reviewer Matching Board

A single-page reviewer assignment dashboard built with **Laravel 11 (PHP API)** and **Angular 10**.

The application allows an editor to:
- View pending academic articles.
- View available reviewers.
- Assign a reviewer to an article.
- Prevent an assignment when the reviewer and article author belong to the same university.
- View the current saved reviewer assignment after refreshing the dashboard.

The same-university rule is enforced by the Laravel backend. The frontend check is only for immediate user feedback.

## Technology

- Backend: PHP 8.2+ and Laravel 11
- Frontend: Angular 10, TypeScript, RxJS
- Data source: supplied JSON mock data
- Assignment storage: JSON file (`backend/storage/app/assignments.json`)

## Project structure

```text
reviewer-matching-board/
├── backend/                 # Laravel 11 API
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   ├── Http/Requests/
│   │   └── Services/
│   ├── bootstrap/
│   ├── routes/api.php
│   └── storage/app/
│       ├── mock_openalex_data.json
│       └── assignments.json
├── frontend/                # Angular 10 application
│   └── src/app/
└── README.md
```

## Prerequisites

Install the following:

- PHP 8.2 or later
- Composer
- Node.js 12.x (recommended for this Angular 10 project)
- npm

## 1. Set up and run the backend

Open a terminal in the project root:

```bash
cd backend
```

Install PHP dependencies:

```bash
composer install
```

Create your local environment file if it does not already exist:

```bash
cp .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

In `backend/.env`, use file-based local drivers so the API does not require a database for sessions, cache, or queues:

```env
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

The assignment data itself is stored in `storage/app/assignments.json`; no database migration is required for this assignment.

Start the Laravel development server:

```bash
php artisan serve
```

The API will be available at:

```text
http://127.0.0.1:8000/api
```

The API routes are registered in `backend/bootstrap/app.php`. You do not need to run `php artisan install:api`.

## 2. Set up and run the frontend

Open another terminal from the project root:

```bash
cd frontend
```

Install the Node dependencies:

```bash
npm install
```

Start the Angular development server:

```bash
npm start
```

Open the application:

```text
http://localhost:4200
```

The frontend API base URL is configured in:

```text
frontend/src/environments/environment.ts
```

Its local value is:

```typescript
apiUrl: 'http://127.0.0.1:8000/api'
```

If the backend runs on a different host or port, update this URL accordingly.

## 3. API endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/articles` | Returns the article list |
| GET | `/api/reviewers` | Returns the reviewer list |
| GET | `/api/assignments` | Returns the current saved assignments |
| POST | `/api/assign` | Assigns or replaces the reviewer for an article |

Example request body for `POST /api/assign`:

```json
{
  "articleId": "art_101",
  "reviewerId": "rev_002"
}
```

The additional `GET /api/assignments` endpoint allows the dashboard to restore the current assignment state after a page refresh.

## 4. Assignment rule and storage behavior

- An assignment is rejected if the article author's university and the reviewer's university match (case-insensitive comparison after normalization).
- The backend returns **HTTP 409 Conflict** for a same-university assignment.
- The backend also validates that the supplied article and reviewer IDs exist.
- One current assignment is maintained per article. Assigning a different reviewer to an already assigned article updates that article's existing assignment instead of adding a second current assignment.
- Assignment records are stored in `backend/storage/app/assignments.json`.
- The supplied `mock_openalex_data.json` file is used as the source for articles and reviewers and should remain unchanged.

## 5. Quick test cases

| Article | Reviewer | Expected result |
|---|---|---|
| `art_101` (Stanford University) | `rev_001` (Stanford University) | Rejected |
| `art_101` (Stanford University) | `rev_002` (MIT) | Allowed |
| `art_102` (University of Toronto) | `rev_003` (University of Toronto) | Rejected |
| `art_102` (University of Toronto) | `rev_004` (Oxford University) | Allowed |

After a successful assignment, refresh the dashboard to confirm that the current reviewer is still displayed.

## 6. Notes for repository setup

Do not commit generated or machine-specific files:

- `backend/vendor/` — recreated by `composer install`
- `frontend/node_modules/` — recreated by `npm install`
- `backend/.env` — contains local environment settings and the application key

Commit `backend/.env.example`, `backend/composer.json`, `backend/composer.lock`, `frontend/package.json`, and `frontend/package-lock.json` so another developer can install the required dependencies.

For a production deployment, configure the real frontend API URL, use an appropriate persistent database, enable editor authentication/authorization, and configure CORS for the deployed frontend origin.