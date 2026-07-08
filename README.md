# SciGather

A PHP + MySQL web application for managing a scientific conference: article submissions, tracks and program, user registration/login, article voting, and Q&A on submitted papers.

## Features

- **User authentication** — registration and login with salted/hashed password storage (`inc/autentica.inc.php`)
- **Article catalogue** — list and detail pages for submitted articles, grouped by track (`article_list.php`, `article_details.php`)
- **Voting** — logged-in users can vote on articles (`do_vote.php`)
- **Q&A** — logged-in users can post questions on articles (`do_question.php`)
- **Conference info** — program, tracks, location, and general info pages (`program.php`, `tracks.php`, `location.php`, `other_information.php`)
- **Info requests** — a contact/info-request form for visitors (`info_request.php`)

## Tech stack

- PHP (procedural, `mysqli`)
- MySQL / MariaDB
- Bootstrap 4 for layout, custom CSS (`template.css`, `css/`)

## Database

The `database/` folder contains SQL dumps for each table:
- `users.sql` — registered users and credentials
- `articles.sql` — submitted articles (track, title, author, description)
- `votes.sql` — article votes
- `questions.sql` — questions posted on articles
- `info_requests.sql` — visitor info requests
- `projectdb.sql` — full database dump (all tables combined)

To set up locally: import `database/projectdb.sql` into a MySQL/MariaDB server, then point `inc/config.inc.php` at your local database credentials.

## Running locally

1. Set up a local PHP + MySQL environment (e.g. XAMPP, MAMP, or Laragon).
2. Import `database/projectdb.sql`.
3. Update the connection details in `inc/config.inc.php` if needed.
4. Place the project folder in your server's document root and open `homepage.php` in the browser.

> **Note:** `inc/config.inc.php` in this repo contains only local development defaults (empty root password), suitable for a local setup — not intended for a public/production deployment as-is.

## Project structure

```
├── homepage.php / template.php / template.css
├── login.php, register.php, do_login.php, do_register.php, logout.php
├── article_list.php, article_details.php, do_vote.php, do_question.php
├── program.php, tracks.php, location.php, other_information.php
├── info_request.php, do_info.php
├── inc/
│   ├── config.inc.php        # DB connection + password hashing helper
│   └── autentica.inc.php     # authentication/session logic
├── database/                 # SQL schema + seed data
├── css/                      # page-specific stylesheets
└── media/, header.jpg, logo.png
```
