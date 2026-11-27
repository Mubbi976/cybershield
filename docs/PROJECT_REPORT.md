# CyberShield – Phishing Awareness Simulator

## 1. Introduction

CyberShield is a locally hosted educational application for practicing how to recognize and safely handle suspicious email. It uses fictional scenarios and controlled in-app links; it does not send email or collect credentials.

## 2. Problem Statement

Students need a safe way to practice recognizing social-engineering techniques and receive feedback. Real phishing campaigns are inappropriate for this learning objective because they could expose users or third parties to risk. CyberShield provides a controlled simulation and saves learning results for review.

## 3. Objectives

- Provide fictional email scenarios for awareness training.
- Explain suspicious indicators and safe responses.
- Store accounts, scenarios, and attempts in a relational database.
- Apply server-side authentication, role checks, validation, and scoring.
- Provide students and administrators with data-driven summaries.

## 4. Scope

The current implementation includes student registration and login, administrator and instructor accounts, protected role dashboards, ten seeded scenarios, scenario search and difficulty filtering, interactive email simulations, local-only simulated links, rule-based indicator scores, knowledge questions, server-calculated scores, attempt history, user-submitted reports, basic account status management, and CSV attempt export.

The student dashboard, administrator overview, instructor views, and category analytics query database records. Empty dashboards show empty states rather than fabricated activity.

## 5. System Requirements

- Windows with XAMPP
- Apache and MySQL/MariaDB
- PHP 8.2 with PDO MySQL enabled
- A modern browser

The project is installed under `C:\xampp\htdocs\cybershield`. Import `database\schema.sql` and then `database\seed.sql` into MySQL. The application uses the `cybershield_db` database and defaults to the local XAMPP MySQL connection (`127.0.0.1:3306`, user `root`, empty password). Environment variables can override these defaults.

## 6. Functional Requirements and Current Status

Implemented workflows:

- Student registration and email/username login using password hashes.
- Logout, session ID regeneration on login, and session inactivity timeout.
- Role-protected student, instructor, and administrator pages.
- Database-backed scenario listing and individual simulation views.
- Controlled local warning page for simulated links.
- Server-side decision and answer scoring; persisted attempts and answers.
- Student-specific result lookup, preventing URL access to another student's attempt.
- Admin account activation/deactivation and scenario publication-state management.
- Admin review of submitted scenario reports.
- CSV export with formula-prefix neutralization.
- Local demonstration password reset with hashed, expiring, single-use database tokens; no SMTP delivery is claimed.

Not implemented or incomplete:

- Scenario/question/indicator authoring and editing interfaces.
- Class enrollment, scenario assignment, or class-scoped instructor permissions.
- Student dashboard charts, performance-over-time and category decision breakdowns.
- Complete analytics such as common-missed-indicator calculations and scenario difficulty ranking.
- Complete achievement and gamification workflows; achievement records are only partially awarded.
- A comprehensive learning curriculum and knowledge-check system for every requested topic.
- Full pagination and export filters.
- A complete automated authorization, CSRF, XSS, SQL injection, and duplicate-submission test suite.

These are known project gaps and should not be represented as finished features.

## 7. Architecture and Database Design

The browser sends requests to PHP page handlers and API endpoints. Reusable includes provide session and authorization helpers, CSRF tokens, output escaping, shared layout, and PDO database access. MySQL tables cover users, scenarios, questions, answer options, indicators, attempts, answers, reports, achievements, notifications, reset tokens, and audit records. InnoDB foreign keys and unique constraints preserve relational integrity.

## 8. Application Workflow

1. A student registers or signs in.
2. The student opens a published scenario and inspects its fictional email.
3. The simulation displays scenario-specific indicators and a rule-based risk score.
4. The student chooses an action and answers the scenario knowledge check.
5. The server verifies submitted values against database records, calculates the score, and saves the attempt and answer rows.
6. The student sees the result and can review their own attempt later.

## 9. Security and Safety

- PDO prepared statements are used for database operations involving request input.
- Passwords use PHP's password hashing and verification functions.
- State-changing forms use session-bound CSRF tokens.
- Protected routes verify roles on the server; attempt results are scoped to the logged-in student.
- Output is escaped with `htmlspecialchars`.
- Session cookies are HttpOnly and SameSite=Lax; sessions expire after inactivity.
- Security response headers are configured.
- CSV cells beginning with formula characters are neutralized.
- Simulated links stay on the local application and do not request credentials or download files.

This is an educational application, not a production email security gateway. The rule engine uses configured scenario indicators and severity weights; its score is an educational signal, not a threat-detection verdict.

## 10. Verification and Test Results

The following checks were executed:

- PHP 8.2 syntax validation passed for all PHP files.
- MySQL schema and seed scripts imported successfully.
- Database verification found 4 demo users, 10 scenarios, 15 indicators, and 10 questions.
- The standalone scoring test passed.
- Browser smoke tests confirmed the landing page, student login/dashboard, simulation, submitted result, logout, and administrator login/dashboard.
- One student simulation was saved in MySQL with one answer row and a score of 80/100.
- `http://localhost/cybershield/` returned HTTP 200 through XAMPP Apache.

These checks do not constitute a complete security audit or the full manual test matrix from the original requirements.

## 11. Configuration and Accounts

The seed data does not create accounts or include shared passwords. Register accounts through the application; assign administrator or instructor roles only through the local database during development.

## 12. Limitations and Future Work

SMTP is not configured; local password reset displays a demonstration token instead of delivering email. Instructor views currently aggregate platform-level data because class and enrollment tables are not implemented. Scenario authoring, charts, detailed analytics, full gamification, and broader automated tests remain future work. Scoring weights and question point totals should also be aligned and tested for every scenario before treating percentages as comparable.

## 13. Conclusion

CyberShield currently provides a working XAMPP-hosted foundation with real MySQL persistence, role-based entry points, safe fictional simulations, and server-side scoring. Database import, primary browser flows, and a sample persisted attempt were verified. The incomplete features listed above remain necessary before the application can meet the full original acceptance criteria.
