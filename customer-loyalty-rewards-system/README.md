# LoyaltyHub — Customer Loyalty Rewards System

A PHP + MySQL starter application for a factory that sells boxed physical products. Customers enter a unique code from inside a product box to earn points, then redeem points for rewards. Factory owners manage codes, customers, rewards and programme activity.

## Features

- Customer registration, login and customer dashboard
- One-time product-code verification and point crediting
- Transaction-safe code redemption to reduce duplicate/replay claims
- Customer reward store with balance checks and redemption history
- Admin dashboard with programme metrics
- Generate batches of unique codes with configurable point values
- Manage reward availability and view customers/activity
- Password hashing, prepared SQL statements, session checks and CSRF tokens

## Technology

- PHP 8.1+
- MySQL 8+ / MariaDB
- HTML, CSS, JavaScript
- XAMPP for local development

## Run locally with XAMPP

1. Install and open XAMPP.
2. Start **Apache** and **MySQL**.
3. Copy this folder into `C:\\xampp\\htdocs\\customer-loyalty-rewards-system`.
4. Open `http://localhost/phpmyadmin`.
5. Create/import the database by selecting **Import** and choosing `database/schema.sql`. The SQL file creates the `loyalty_rewards` database and tables.
6. Check `config/config.php`. The default XAMPP settings are host `localhost`, database `loyalty_rewards`, user `root`, blank password. Update if yours differ.
8. Open `http://localhost/customer-loyalty-rewards-system/`.

## Demo access

- Admin: `admin@loyaltyhub.test`
- Password: `Admin@123`
- Demo product codes: `LH-DEMO50` (50 points), `LH-DEMO100` (100 points)

Create a customer account using **Create a customer account**, sign in as the customer, and submit one demo code. Then sign in as admin to see the dashboard update. A product code is single-use.

## Important setup note

If you use a different folder name, update the `/customer-loyalty-rewards-system/` base paths in `includes/functions.php`, `includes/header.php` and the page redirects. For the easiest setup, keep the folder name exactly as shown.

## Security and production limitations

This is an educational assignment starter, not a production-ready rewards platform. Use HTTPS, environment-based secrets, rate limiting, stronger admin provisioning, audit monitoring, backup procedures and a reviewed deployment configuration before real-world use. Product codes are created in the admin panel; in a real factory, securely print and distribute codes into sealed packaging. A code proves possession of a valid unused package code, not independently verified payment. For higher assurance, pair codes with retailer/POS purchase records or receipts.

## Tests

See `tests/MANUAL_TEST_PLAN.md` for the manual test checklist and expected results. Run the checks locally and record the actual result/date before submission.

## Repository documentation

- `ASSUMPTIONS.md` — decisions made where the brief is silent
- `ARCHITECTURE.md` — stack, data model and flow diagram
- `AI_LOG.md` — template to record real prompts, AI errors and corrections
- `tests/MANUAL_TEST_PLAN.md` — manual test cases

## GitHub

Create one **public** repository and push this complete project. Add your deployed URL here only after deploying and testing it.
