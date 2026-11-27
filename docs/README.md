# CyberShield - Phishing Awareness Simulator

CyberShield is a local PHP/MySQL phishing-awareness education application.

## Requirements
- XAMPP with PHP 8.2 and MariaDB/MySQL
- A modern browser
- Port 80 or the provided local PHP preview server

## Installation
1. Copy the project to `C:\xampp\htdocs\cybershield`.
2. Start Apache and MySQL in XAMPP.
3. Import `database/schema.sql`, then `database/seed.sql`.
4. Open `http://localhost/cybershield/` if Apache port 80 is available.

For this workspace, the database has been created and the project is currently available through:
`http://127.0.0.1:8080/cybershield/`

## Accounts
No accounts or shared passwords are seeded. Register a student account in the application. To create an administrator or instructor account for local development, register an account and update its role directly in your local database, for example:

```sql
UPDATE users SET role = 'admin' WHERE username = 'your_username';
```

Use `instructor` instead of `admin` to create an instructor account.

## Database configuration
Default local values are `127.0.0.1`, port `3306`, database `cybershield_db`, user `root`, and an empty password. Override with `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables.

## Security
The application uses PDO prepared statements, password hashing, server-side role checks, CSRF tokens, secure session cookies, session timeout, output escaping, security headers, and CSV formula neutralization.

## Password reset
The password-reset demonstration generates a local, hashed, expiring, single-use token. It does not claim to send email. Use `auth/forgot_password.php`, then the displayed token at `auth/reset_password.php`.

## Safety
All emails and links are fictional. Simulated links remain inside CyberShield and never collect credentials or connect to real phishing sites.

## Tests
Run syntax validation:
`C:\xampp\php\php.exe -l <php-file>`

Run scoring test:
`C:\xampp\php\php.exe tests/test_scoring.php`
