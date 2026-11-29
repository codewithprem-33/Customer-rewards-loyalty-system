# Manual test plan

Run these tests in your local XAMPP environment. Record the actual result and date in the final column before submission.

| ID | Test | Steps | Expected result | Actual result |
|---|---|---|---|---|
| T01 | Customer registration | Register a new customer with valid details | Account is created and user can sign in | Pending |
| T02 | Duplicate email | Register again using same email | Duplicate account is rejected | Pending |
| T03 | Customer login | Sign in with correct customer credentials | Customer dashboard opens | Pending |
| T04 | Admin login | Sign in with demo admin credentials | Admin dashboard opens | Pending |
| T05 | Valid code | Customer submits `LH-DEMO50` | 50 points credited once | Pending |
| T06 | Reused code | Submit `LH-DEMO50` again | Request rejected; balance unchanged | Pending |
| T07 | Invalid code | Submit a random code | Request rejected; balance unchanged | Pending |
| T08 | Generate codes | Admin generates 5 codes for 25 points | Five unique active codes appear | Pending |
| T09 | Redeem affordable reward | Customer with enough points claims a reward | Points deducted and redemption recorded | Pending |
| T10 | Insufficient points | Customer tries a reward costing more than balance | Claim rejected; balance unchanged | Pending |
| T11 | Pause reward | Admin pauses a reward | Reward is no longer offered to customers | Pending |
| T12 | Role protection | Customer manually opens an `/admin/` page | Customer is redirected to login | Pending |

**Evidence to capture:** screenshots of customer dashboard, successful code claim, reused-code rejection, admin dashboard, generated codes, reward claim and activity history.

**Important:** Do not leave `Pending` in your submitted report. Execute each test and replace it with `Pass` or `Fail` plus a brief note.
