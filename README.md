# CampusConnect — Student Resource & Campus Engagement Portal

**Academic web application | PHP · MySQL · JavaScript · HTML · CSS**

CampusConnect is a student-focused portal built to bring campus events, resources, and social features together in a single web interface. This repository documents an academic project and preserves its original implementation.

> **Project status:** Coursework / prototype. The source has not been verified as ready for public deployment. Review [`SECURITY_REVIEW.md`](SECURITY_REVIEW.md) before exposing any installation to the internet.

## Features represented in the source

- Student registration, sign-in, profile updates and password recovery pages
- Campus event listings, details, creation and editing
- Event registration and cancellation through AJAX endpoints
- Event calendar and announcements
- Campus resource listing and detail pages
- Student social feed and comments, with notification-related endpoints

These are features found in the code; end-to-end behavior has not been independently verified.

## Technology

| Layer | Technology |
| --- | --- |
| Backend | PHP, MySQL (`mysqli`) |
| Frontend | HTML, CSS, JavaScript, Bootstrap references |
| Dynamic requests | PHP AJAX endpoints |
| Local development | A PHP/MySQL-capable development stack such as XAMPP |

## Project structure

```text
ajax/                  Asynchronous request endpoints
assets/css/            Styles
assets/js/             Frontend script directory
config/database.php    Database connection and local base URL
includes/              Shared headers and footer
index.php               Entry page
events.php              Campus events
calendar.php            Calendar
resources.php           Campus resources
social.php              Student social area
login.php, signup.php   Account flows
logo.png                Application logo
```

## Running locally (development only)

1. Install a local PHP + MySQL environment (such as XAMPP).
2. Copy the repository into your local server's web root under `campusconnect/`.
3. Create a **local-only** MySQL database named `db_campusconnect`, or adapt `config/database.php` to your own local configuration.
4. **Important:** The uploaded archive does **not** include an SQL database schema or seed script. You will need the original database definition from the project to run all pages; the repository alone is not a complete turnkey installation.
5. With the database configured and the local web server running, open `http://localhost/campusconnect/`.

Do not deploy this prototype publicly without addressing the issues in the security review. Do not use real student or account data in demonstrations.

## Screenshots

Real application screenshots can be added later under `screenshots/`. Only use demonstration data with no personal information.

## What this project demonstrates

- PHP application organization and server-side logic
- Database-backed web development concepts
- Student and event management workflows
- AJAX-style interactions
- Frontend integration and debugging

## Limitations and security notes

The original source uses inconsistent password handling (including plain-text and MD5 comparisons) and contains SQL queries assembled with user input. These approaches are not secure for production use. The project is supplied for academic review, **not as a deployed service**. See [`SECURITY_REVIEW.md`](SECURITY_REVIEW.md).

## Author / project context

**Romain Maignan** — Computer Science Technology (Programming), LaSalle College, Montréal.

Portfolio: https://romain1maignan.github.io/  
GitHub: https://github.com/romain1maignan

If this was a group assignment, credit contributors and clarify your individual responsibilities before publishing publicly.
