# AI usage log — complete this with your real interactions

**Important:** This file is a template. Replace the examples below with the actual prompts, tool outputs, observations and corrections from your own development. Do not claim an AI mistake happened unless you actually observed it.

For each entry record:
- Date and AI tool/model
- Prompt or interaction
- What the AI suggested/generated
- What you checked manually
- Whether it was correct
- Correction and reason

## Interaction 1 — Project structure
- Prompt: "Design a PHP and MySQL folder structure for a customer loyalty rewards application with customer and admin roles."
- Result / decision: Use separate `customer/`, `admin/`, `includes/` and `database/` folders.
- Verification: Confirm each route has the appropriate role check.

## Interaction 2 — Database design
- Prompt: "Suggest relational tables for users, one-time product codes, rewards, redemptions and activity logs."
- Result / decision: Review `database/schema.sql`; keep unique constraints and foreign keys.
- Verification: Import SQL in phpMyAdmin and inspect the tables.

## Interaction 3 — Product code security
- Prompt: "Explain how to prevent a product code from being redeemed more than once in PHP and MySQL."
- Result / decision: Use unique code values, InnoDB transaction, row lock and conditional update.
- Verification: Redeem the same code twice and confirm the second attempt fails.

## Interaction 4 — UI design
- Prompt: "Create a responsive premium dark admin dashboard with sidebar, KPI cards and tables."
- Result / decision: Shared stylesheet in `assets/css/style.css`.
- Verification: Test desktop and mobile widths.

## Interaction 5 — Customer reward flow
- Prompt: "Implement reward redemption with a points balance check and transaction."
- Result / decision: Check and deduct points inside one transaction.
- Verification: Try a reward costing more than the user's balance.

## Interaction 6 — AI mistake / correction (replace with a real case)
- Prompt: [Paste your actual prompt.]
- AI mistake: [Describe the actual incorrect code or advice.]
- How I noticed: [Describe the test, error or code review that exposed it.]
- Fix: [Describe your correction and why it works.]

## Interaction 7 — AI mistake / correction (replace with a second real case)
- Prompt: [Paste your actual prompt.]
- AI mistake: [Describe the actual incorrect code or advice.]
- How I noticed: [Describe the test, error or code review that exposed it.]
- Fix: [Describe your correction and why it works.]

## Interaction 8 — Final review
- Prompt: "Review the assignment requirements against the repository and identify missing documentation, tests and security limitations."
- Result / decision: Update README, assumptions, architecture and test results.
- Verification: Check every assignment requirement manually.
