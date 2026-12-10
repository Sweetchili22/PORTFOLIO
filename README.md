# Michael Dave T. Plana — Portfolio (CodeIgniter 4)

Personal portfolio built with CodeIgniter 4.7.7, PHP 8 and MySQL.
All content is stored in the database and managed from a password-protected admin area.

## Features

- **Public portfolio** at `/`, rendered from the database.
- **Authentication**: admin login at `/login`, hashed passwords, login rate limiting
  (5 attempts per minute), session regeneration, CSRF protection on every form,
  and a password-change page.
- **CRUD** in the admin area (`/admin`) for Experience, Skills, Highlights and Affiliations,
  plus a Profile editor with photo and CV uploads. Each experience can have a photo
  gallery, managed on its edit page and shown on the portfolio with a click-to-enlarge view.
- **Migrations and seeders** that build the database and load the starting content.

## Setup with Laragon

1. Link the project into Laragon's web folder (once):
   ```powershell
   New-Item -ItemType Junction -Path "C:\laragon\www\portfolio" -Target "D:\MY PORTFOLIO"
   ```
2. Start Laragon (**Start All**). The site is served at http://portfolio.test
3. Copy `env` to `.env` and set the database:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://portfolio.test/'
   database.default.hostname = 127.0.0.1
   database.default.database = portfolio
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   ```
   Optionally set the first admin login (otherwise a random password is printed):
   ```ini
   admin.username = admin
   admin.password = choose-a-strong-password
   ```
4. Create the database, run the migrations and load the starting content:
   ```bash
   php spark db:create portfolio
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```
5. Log in at http://portfolio.test/login and change the password under **Account**.

## Database

| Table | Contents |
|-------|----------|
| `users` | Admin logins (password hashes only) |
| `profile` | Name, contact details, intro, about, education, photo and CV paths |
| `experiences` | Roles, organizations, tags, bullet points |
| `experience_photos` | Photos for each experience, with captions (deleted with their experience) |
| `skills` | Skill groups with an icon key and one skill per line |
| `highlights` | The four stat cards in the About section |
| `affiliations` | Organizations and titles |

Undo all migrations with `php spark migrate:rollback`.

## Where things are

| What | Location |
|------|----------|
| Routes | `app/Config/Routes.php` |
| Public page | `app/Controllers/Home.php`, `app/Views/portfolio.php` |
| Login / logout | `app/Controllers/Auth.php`, `app/Filters/AuthFilter.php` |
| Admin CRUD | `app/Controllers/Admin/` (shared logic in `CrudController.php`) |
| Admin views | `app/Views/admin/` |
| Models | `app/Models/` |
| Migrations and seeders | `app/Database/Migrations/`, `app/Database/Seeds/` |
| Starting content and icon list | `app/Config/Portfolio.php` |
| Styles, scripts, photo, CV | `public/assets/` |
| Uploaded files (not in git) | `public/uploads/` |
