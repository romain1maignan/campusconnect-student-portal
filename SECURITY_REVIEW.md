# CampusConnect — Security and publication review

This document accompanies the original academic source. **No application logic was changed** in this GitHub-ready package. It is not a certification that the code is safe to deploy.

## Issues identifiable in this source

1. **Authentication and password storage:** `register.php` handles a password as plain text, while `signup.php`, `ajax/login_ajax.php`, and `reset_password.php` use MD5; `authenticate.php` compares raw passwords. These flows are inconsistent and insecure. Use `password_hash()` and `password_verify()` with a migration plan before real use.
2. **SQL injection exposure:** SQL strings containing interpolated request values occur in registration, login and password reset flows. Use parameterized prepared statements for all untrusted values.
3. **Password recovery:** Review token generation, expiration, disclosure, rate limiting and reset authorization. Never store passwords using MD5.
4. **Authorization and CSRF:** Audit every state-changing endpoint for proper role/user checks and CSRF protection; the presence of a login session alone is not a full authorization check.
5. **Connection settings:** `config/database.php` contains local development defaults, including a MySQL root account with a blank password. This is not an internet-safe configuration. Replace with least-privilege credentials stored outside version control before deploying.
6. **Database setup missing:** No SQL schema was included in the provided ZIP. Verify schema and seed data are non-sensitive before adding them.
7. **Privacy / contribution permissions:** Do not publish real student data, secret tokens or teammates' work without permission. Credit contributors as appropriate.

## Checklist before making the repository public

- [ ] Confirm school / teammate permissions to share code.
- [ ] Verify no passwords, tokens or sensitive personal data are included in files or commit history.
- [ ] Clearly identify academic/prototype status in README.
- [ ] Do not deploy this version as an internet-accessible application.
- [ ] If deploying later, resolve all security issues and perform end-to-end testing first.

## Verification scope

PHP linting can detect syntax errors but cannot establish database compatibility, security, correct business logic or runtime reliability.
