# Jo's Jobs — PHP Recruitment Website

A full-stack recruitment website built with PHP 8, MySQL, and Docker 
as part of a Web Programming university assignment.

## Features
- Dynamic job listings filtered by category, title, and location
- Job application form with CV upload
- Contact form saving enquiries to database
- Admin area with staff and client login (role-based access)
- Archive and restore jobs
- Staff account management (add and delete)
- Enquiry management with staff tracking
- Dynamic copyright year and navigation categories

## Tech Stack
- **Backend:** PHP 8
- **Database:** MySQL / MariaDB
- **Frontend:** HTML, CSS
- **Database Access:** PDO with prepared statements
- **Testing:** PHPUnit 11 with mock objects
- **Coverage:** Xdebug — 95% controller coverage
- **Environment:** Docker + docker-compose

## Architecture
- Single entry point router (index.php)
- Master layout templates (no repeated HTML)
- Reusable DatabaseTable class for all DB operations
- MVC-style controllers (AdminController, JobController, 
  CategoryController, ClientController, EnquiryController)
- Session-based access control
- bcrypt password hashing with password_verify()
- XSS prevention with htmlspecialchars()

## Testing
30 PHPUnit tests across 7 test files — 51 assertions, all passing.

```bash
docker compose exec php ./vendor/bin/phpunit tests/ --testdox
```

## Code Coverage
```bash
docker exec -it php_app php -d xdebug.mode=coverage \
  ./vendor/bin/phpunit --coverage-html coverage-report
```
Open `coverage-report/index.html` in your browser.

## Setup
1. Clone the repository
2. Run `docker compose up -d`
3. Import `database.sql` into MySQL
4. Visit `http://localhost:8000`

## Admin Login
Import the SQL file — a default admin account is included.
