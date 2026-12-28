# Book Management System

A small PHP + MySQL web app for managing a library's books (add, list, search/filter, edit, delete) and categories. Runs entirely in Docker.

## Features
- Add, list, edit and delete books (delete asks for confirmation)
- Search by title or author, filter by category
- Add and list categories (own table)
- All queries use PDO prepared statements

## Tech Stack
PHP 8.2 (Apache), MySQL 8.0, phpMyAdmin, Docker Compose

## Setup
```bash
git clone https://github.com/<owner>/<repo>.git
cd <repo>
cp .env.example .env
docker compose up -d --build
```
- App: http://localhost:8080
- phpMyAdmin: http://localhost:8081 (use the DB_USER / DB_PASSWORD from your `.env`)

The database is created from `database/init.sql` on the first start. To reset it:
```bash
docker compose down -v
docker compose up -d --build
```

## Project Structure
```
book-management/
├── docker-compose.yml
├── Dockerfile
├── .env.example
├── database/init.sql
└── src/
    ├── config/db.php
    ├── includes/ (header, footer, validation)
    ├── books/ (add, list, edit, delete)
    ├── categories/index.php
    ├── assets/ (css, js)
    └── index.php
```

## Members and Roles
| Member | Role |
|---|---|
| Bautista, Lawrence Jr. C. | Leader and Programmer (Add book, Docker) |
| Batacan, Elaine Grace S. | Programmer and Checker (List books, Database) |
| Beato, Jerome Ivan P. | Programmer and Checker (Search/filter, Categories) |
| Bella, Ralph Kenneth D. | Programmer and Checker (Edit book, UI) |
| Bernal, Mars Jairus G. | Programmer and Checker (Delete book, README/QA) |

## Screenshots
_Add screenshots of the home page, book list, add/edit form, search results and categories here._

## Merge Conflict Log
_Add a screenshot of the conflict and of the resolution here, with a short description of which file and which members were involved._

## Edit Book
1. Open the book list and click Edit on a book.
2. Change the details, then click Save Changes and confirm.
3. An ISBN already used by another book is not allowed.
4. Click Back to book list to leave without saving.