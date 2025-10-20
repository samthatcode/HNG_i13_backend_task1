````markdown
# String Analyzer API - HNG i13 Stage 1 Backend Task

RESTful API built with Laravel 11 for analyzing strings and computing properties. Deployed on Render at:

[https://hng-i13-backend-task1.onrender.com/api/](https://hng-i13-backend-task1.onrender.com/api/)

## Features

-   **POST /strings**: Create/analyze a string.
-   **GET /strings/{string_value}**: Retrieve a string.
-   **GET /strings**: List strings with filters.
-   **GET /strings/filter-by-natural-language**: Filter using natural language queries.
-   **DELETE /strings/{string_value}**: Delete a string.

Computes: `length`, `is_palindrome`, `unique_characters`, `word_count`, `sha256_hash`, `character_frequency_map`.

## Technologies

-   Framework: Laravel 11
-   Language: PHP 8.3
-   Database: PostgreSQL/MySQL
-   Hosting: Render (Docker)

## API Endpoints

### 1. POST /strings

-   **URL**: `https://hng-i13-backend-task1.onrender.com/api/strings`
-   **Method**: POST
-   **Headers**: `Content-Type: application/json`, `Accept: application/json`
-   **Body**:
    ```json
    { "value": "racecar" }
    ```
````

-   **Success** (201):
    ```json
    {
        "id": "<sha256>",
        "value": "racecar",
        "properties": {
            "length": 7,
            "is_palindrome": true,
            "unique_characters": 4,
            "word_count": 1,
            "sha256_hash": "<sha256>",
            "character_frequency_map": { "r": 2, "a": 2, "c": 2, "e": 1 }
        },
        "created_at": "2025-10-20T18:26:00Z"
    }
    ```
-   **Errors**: 409 (duplicate), 400 (missing value), 422 (invalid value)

### 2. GET /strings/{string_value}

-   **URL**: `https://hng-i13-backend-task1.onrender.com/api/strings/racecar`
-   **Method**: GET
-   **Headers**: `Accept: application/json`
-   **Success** (200): Same as POST response
-   **Error**: 404 (`{"error": "String not found"}`)

### 3. GET /strings

-   **URL**: `https://hng-i13-backend-task1.onrender.com/api/strings?is_palindrome=true&min_length=3`
-   **Method**: GET
-   **Headers**: `Accept: application/json`
-   **Params**: `is_palindrome`, `min_length`, `max_length`, `word_count`, `contains_character`
-   **Success** (200):
    ```json
    {
        "data": [{"id": "<sha256>", "value": "racecar", "properties": {...}, "created_at": "..."}],
        "count": 1,
        "filters_applied": {"is_palindrome": "true", "min_length": "3"}
    }
    ```
-   **Error**: 400 (invalid params)

### 4. GET /strings/filter-by-natural-language

-   **URL**: `https://hng-i13-backend-task1.onrender.com/api/strings/filter-by-natural-language?query=single%20word%20palindromic%20strings`
-   **Method**: GET
-   **Headers**: `Accept: application/json`
-   **Params**: `query` (e.g., "single word palindromic strings")
-   **Success** (200):
    ```json
    {
        "data": [{"id": "<sha256>", "value": "racecar", "properties": {...}, "created_at": "..."}],
        "count": 1,
        "interpreted_query": {
            "original": "single word palindromic strings",
            "parsed_filters": {"word_count": 1, "is_palindrome": true}
        }
    }
    ```
-   **Errors**: 400 (invalid/missing query), 422 (conflicting filters)

### 5. DELETE /strings/{string_value}

-   **URL**: `https://hng-i13-backend-task1.onrender.com/api/strings/racecar`
-   **Method**: DELETE
-   **Headers**: `Accept: application/json`
-   **Success** (204): Empty body
-   **Error**: 404 (`{"error": "String not found"}`)

## Setup (Local)

### Prerequisites

-   PHP >= 8.3
-   Composer
-   PostgreSQL/MySQL
-   Docker (optional)
-   Git

### Steps

1. **Clone**:
    ```bash
    git clone https://github.com/samthatcode/HNG_i13_backend_task1.git
    cd HNG_i13_backend_task1
    ```
2. **Install**:
    ```bash
    composer install
    ```
3. **Environment**:
    ```bash
    cp .env.example .env
    ```
    Edit `.env`:
    ```env
    APP_URL=http://localhost:8000
    DB_CONNECTION=pgsql
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_DATABASE=your_database
    DB_USERNAME=your_username
    DB_PASSWORD=your_password
    ```
4. **Key**:
    ```bash
    php artisan key:generate
    ```
5. **Migrate**:
    ```bash
    php artisan migrate
    ```
6. **Run**:
    ```bash
    php artisan serve
    ```

## Dependencies

-   PHP 8.3+
-   Laravel 11.x
-   PostgreSQL/MySQL
-   Composer: `illuminate/support`, `illuminate/http`, `illuminate/database` (see `composer.json`)
-   Install: `composer install`

## Deployment (Render)

1. Create PostgreSQL on Render, copy internal DB URL.
2. Fork this repo.
3. Create Web Service on Render, select Docker, link repo.
4. Set env vars:
    ```env
    APP_KEY=<php artisan key:generate --show>
    APP_ENV=production
    APP_DEBUG=false
    DATABASE_URL=<render_db_url>
    DB_CONNECTION=pgsqlਮ
    ```
5. Deploy, run `php artisan migrate --force`.

## Testing

Tested with Postman. Collection: `postman_collection.json` in repo.

-   **Sample Workflow**:
    1. POST `/strings` (`{"value": "racecar"}`)
    2. GET `/strings/racecar`
    3. GET `/strings?is_palindrome=true&min_length=3`
    4. GET `/strings/filter-by-natural-language?query=single%20word%20palindromic%20strings`
    5. DELETE `/strings/racecar`
-   **Note**: Render may have a 1-2 min cold start delay.

## Submission

-   **URL**: [https://hng-i13-backend-task1.onrender.com/api/](https://hng-i13-backend-task1.onrender.com/api/)
-   **Repo**: [https://github.com/samthatcode/HNG_i13_backend_task1]
-   **Name**: [Your Full Name]
-   **Email**: [version.control.dev@gmail.com]
-   **Stack**: Laravel/PHP

## Contact

Reach out via [version.control.dev@gmail.com] or HNG Slack.

5. Submit via Slack `/stage-one-backend`.
