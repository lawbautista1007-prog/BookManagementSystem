# PLAN.md: Book Management System

**Group name:** _<Group 6>_
**Repository name:** `book-management-system`
**Tech stack:** PHP 8.x, MySQL 8.x, Docker + Docker Compose
**Date planned:** December 15, 2026

## Project Goal

Build a small Book Management System where a librarian can add, view, search/filter, edit and delete books, and manage categories. The whole app runs with `docker compose up -d --build`.

## Task Distribution Plan

| Member name               | Role                                    | Assigned tasks / features                                                                                                                                           | Branch name(s)                                | Target date       |
| ------------------------- | --------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------- | ----------------- |
| Bautista, Lawrence Jr. C. | Leader (Repo Maintainer) and Programmer | Repo setup, collaborators, branch protection, Projects board; **Add book** (form + insert query); Docker setup (`Dockerfile`, `docker-compose.yml`, `.env.example`) | `feature/add-book`, `feature/docker-setup`    | December 16, 2026 |
| Batacan, Elaine Grace S.  | Programmer and Checker                  | **List books** (table of all books); Database (`database/init.sql`, seed data, `config/db.php`)                                                                     | `feature/list-books`, `feature/database-init` | December 16, 2026 |
| Beato, Jerome Ivan P.     | Programmer and Checker                  | **Search / filter** (title, author, category); **Categories** (add / list, own table)                                                                               | `feature/search-filter`, `feature/categories` | December 17, 2026 |
| Bella, Ralph Kenneth D.   | Programmer and Checker                  | **Edit book** (update form + update query); UI (CSS layout, form validation)                                                                                        | `feature/edit-book`, `feature/ui-styling`     | December 17, 2026 |
| Bernal, Mars Jairus G.    | Programmer and Checker                  | **Delete book** (with confirmation prompt); QA and `README.md` (setup steps, screenshots, member list, Merge Conflict Log)                                          | `feature/delete-book`, `feature/readme`       | December 17, 2026 |

## Review Assignments (who reviews whose PR)

| Author   | Reviewer |
| -------- | -------- |
| Bautista | Batacan  |
| Batacan  | Beato    |
| Beato    | Bella    |
| Bella    | Bernal   |
| Bernal   | Bautista |

## GitHub Issues (one per task, each with an assignee)

| #   | Issue title                                             | Assignee |
| --- | ------------------------------------------------------- | -------- |
| 1   | Set up repo, collaborators and branch protection        | Bautista |
| 2   | Create Docker setup (Dockerfile, compose, .env.example) | Bautista |
| 3   | Add book: form and insert query                         | Bautista |
| 4   | Create database schema, seed data and db.php            | Batacan  |
| 5   | List books in a table                                   | Batacan  |
| 6   | Search by title/author and filter by category           | Beato    |
| 7   | Categories: add and list                                | Beato    |
| 8   | Edit book: form and update query                        | Bella    |
| 9   | UI: CSS layout and form validation                      | Bella    |
| 10  | Delete book with confirmation prompt                    | Bernal   |
| 11  | Write README and test all features                      | Bernal   |

## Project Board (GitHub Projects)

Columns: **To Do → In Progress → In Review → Done**. All Issues are added to the board and moved as work progresses.

## Team Agreements

- **Branch naming:** `feature/<short-name>`, `fix/<short-name>` (example: `feature/add-book`)
- **Commit message format:** short, verb-first message (example: `Add search by author on book list`)
- **Review rule:** every Pull Request needs at least 1 approval from another member before merging
- **No one pushes directly to `main`**
- **PR description:** include `Closes #<issue-number>` and a screenshot if the change is visible
- **Database access:** PDO or MySQLi prepared statements for all queries
- **Secrets:** never commit `.env` or real passwords; only commit `.env.example`
- **Merge conflict exercise:** two members edit the same line of `index.php` on different branches; the second resolves it locally and documents it in the README under "Merge Conflict Log"
- **Communication:** group chat for daily updates, plus a short check-in at each lab session
- **Minimum per member:** 5 meaningful commits, 1 Pull Request opened, 1 teammate's PR reviewed
