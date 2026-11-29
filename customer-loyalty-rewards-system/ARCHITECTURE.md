# Architecture

## Stack and reasons

- **Core PHP:** straightforward server-side routing and form processing; no framework installation is needed.
- **MySQL/InnoDB:** relational integrity, unique product codes, foreign keys and transactions.
- **HTML/CSS/JavaScript:** responsive dark dashboard interface and small client-side copy interaction.
- **XAMPP:** convenient local Apache + MySQL environment for student development.

## Main components

- `customer/`: customer dashboard, product-code claim, reward store and history.
- `admin/`: factory-owner overview, code generator, reward manager, customer list and activity log.
- `includes/`: shared database, session, validation, CSRF and layout code.
- `database/schema.sql`: database schema and demo seed data.

## Data model

- `users` — customer/admin identities and current points balance.
- `product_codes` — unique package code, points, status and redemption owner/time.
- `rewards` — reward catalogue and points cost.
- `redemptions` — customer reward claims and points spent.
- `activity_logs` — auditable earning/spending events.

## Entity relationship diagram

```mermaid
erDiagram
    USERS ||--o{ PRODUCT_CODES : redeems
    USERS ||--o{ REDEMPTIONS : makes
    REWARDS ||--o{ REDEMPTIONS : selected_in
    USERS ||--o{ ACTIVITY_LOGS : generates
    USERS {
      int id PK
      string name
      string email UK
      string password_hash
      string role
      int points_balance
    }
    PRODUCT_CODES {
      int id PK
      string code UK
      int points_value
      string status
      int redeemed_by FK
    }
    REWARDS {
      int id PK
      string name
      int points_cost
      boolean is_active
    }
    REDEMPTIONS {
      int id PK
      int user_id FK
      int reward_id FK
      int points_spent
      string status
    }
    ACTIVITY_LOGS {
      bigint id PK
      int user_id FK
      string activity_type
      int points
    }
```

## Product-code claim flow

1. Customer signs in and submits the package code.
2. Server validates the CSRF token and normalizes the code.
3. A transaction selects the code row `FOR UPDATE`.
4. Server confirms the code exists and is active.
5. Server changes its status to `redeemed`; a conditional update ensures only one request wins.
6. Server credits the customer's balance and inserts an activity record.
7. Transaction commits. On any failure, the transaction rolls back.

## Reward redemption flow

1. Customer selects an active reward.
2. A transaction locks the reward and customer balance rows.
3. Server confirms the reward is active and the balance is sufficient.
4. Points are deducted, redemption and activity rows are inserted, and the transaction commits.
