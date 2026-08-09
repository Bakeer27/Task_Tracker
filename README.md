# Team Task Tracker

Simple full-stack task tracker built with **Laravel** (REST API + Blade/Alpine frontend) and **MySQL**.

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
# Configure DB credentials in .env
npm install
php artisan migrate
```

## Startup

```bash
# Terminal 1 – backend + UI
php artisan serve

# Terminal 2 – Vite assets
npm run dev
```

- **Frontend URL:** http://127.0.0.1:8000/tasks  
- **Backend API base URL:** http://127.0.0.1:8000/api  

## Endpoints

| Method | Endpoint | Purpose |
|--------|----------|---------|
| POST | `/api/tasks` | Create a task |
| GET | `/api/tasks` | List tasks (`?status=pending` or `completed`) |
| GET | `/api/tasks/:id` | Get one task (show) |
| PUT | `/api/tasks/:id` | Update a task (title, priority, status) |
| PATCH | `/api/tasks/:id/status` | Update task status only |
| DELETE | `/api/tasks/:id` | Delete a task |

## Valid API request example

`POST /api/tasks`

```json
{
  "title": "Prepare weekly report",
  "priority": "high"
}
```

Expected: **HTTP 201**

```json
{
  "data": {
    "id": "TSK-1001",
    "title": "Prepare weekly report",
    "priority": "high",
    "status": "pending",
    "createdAt": "2026-08-09T06:00:00.000000Z"
  }
}
```

## Error response example

`POST /api/tasks`

```json
{
  "title": "",
  "priority": "urgent"
}
```

Expected: **HTTP 400**

```json
{
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Title is required"
  }
}
```

## Request flow

1. User submits the form or changes the status filter in the Blade/Alpine UI.  
2. Alpine.js sends a JSON request to `/api/tasks` (or related endpoint).  
3. Laravel API route → `Api\TaskController` validates input and reads/writes MySQL.  
4. API returns `{ "data": ... }` or `{ "error": ... }`.  
5. UI updates the list and shows loading, success, empty, or error states.

## Production improvements

For production, add authentication, automated API/UI tests, structured logging, rate limiting, and deploy behind HTTPS with environment-based config. Consider queueing for heavier workloads and stricter input sanitization/monitoring.
