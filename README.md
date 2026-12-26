# Student Registration

The form uses HTML, CSS, and JavaScript in the browser, with a PHP endpoint and MySQL database for storing registrations.

## Database setup

1. Create the database and table by running `schema.sql` in MySQL Workbench or with the MySQL command-line client.
2. Configure these environment variables before starting PHP:
   - `DB_HOST` — MySQL server hostname
   - `DB_PORT` — MySQL port (defaults to `3306`)
   - `DB_NAME` — database name (created by `schema.sql`: `student_registration`)
   - `DB_USER` — MySQL username
   - `DB_PASSWORD` — MySQL password
3. Make sure PHP has the PDO MySQL extension enabled.
4. Start the app from this folder with `php -S localhost:8000`, then open <http://localhost:8000>.

For a local PowerShell session, set the variables before starting the PHP server:

```powershell
$env:DB_HOST = "127.0.0.1"
$env:DB_PORT = "3306"
$env:DB_NAME = "student_registration"
$env:DB_USER = "root"
$env:DB_PASSWORD = "your-local-mysql-password"
php -S localhost:8000
```

The endpoint validates each submission and uses a prepared statement. Database credentials are read from the environment; do not put them in source files. Registrations include personal information, so use a trusted database and restrict access to it.
