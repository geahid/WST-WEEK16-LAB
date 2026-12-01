
# Week 16 — Lesson 2, Task 3
## OWASP Top 10 Security Audit

**Project:** Week 16 PHP Authentication and Records Application  
**Audit date:** December 1, 2026  
**Environment:** Local XAMPP Development Environment  
**Reference:** OWASP Top 10 — 2021

## 1. Executive Summary

The application implements several important security protections:

- Passwords are hashed using `password_hash()`.
- Password verification uses `password_verify()`.
- Database queries use PDO prepared statements.
- Session IDs are regenerated after successful login.
- Record queries are restricted to the authenticated user's ID.
- Email changes use CSRF token validation.
- User-controlled output is escaped using `htmlspecialchars()`.
- Security response headers were verified using `curl`.

However, the audit identified security concerns involving access control, configuration, session information exposure, error reporting, and Git configuration.

Some checks remain unverified because the complete source files and dependency inventory were not available.

## 2. OWASP Top 10 Findings

### A01:2021 — Broken Access Control

**Finding:** Vulnerable record lookup without ownership verification.

**File:** `view-vulnerable.php`  
**Lines:** 5–8

The vulnerable query checks only the item ID:

```php
$stmt = $pdo->prepare(
    "SELECT id, owner_id, title FROM items WHERE id = ?"
);
$stmt->execute([$_GET["id"] ?? 0]);
```

It does not verify whether the current user owns the requested record.

**Risk:** A user may access another user's record by changing the ID if the endpoint is reachable and its authentication setup is active.

**Recommendation:**
- Do not expose the vulnerable demonstration endpoint in a deployed application.
- Always include the authenticated user's ID in ownership-sensitive queries.
- Keep the ownership check implemented in `view-fixed.php` and the main records pages.

**Positive control:** `records/index.php` and `records/view.php` use user-scoped queries.

### A02:2021 — Cryptographic Failures

**Finding:** Password hashing is implemented correctly in the reviewed authentication code. Production cryptographic configuration remains unverified.

**Files:** `register.php`, `login.php`, `config.php`

Evidence:
- `register.php` uses `password_hash($password, PASSWORD_DEFAULT)`.
- `login.php` uses `password_verify()`.

**Risk:** Password storage appears appropriately protected, but production HTTPS, database credentials, backups, and secret handling have not been fully audited.

**Recommendation:**
- Continue using secure password hashing.
- Use HTTPS in production.
- Protect database backups.
- Store production credentials securely outside the public web directory.
- Use a database account with limited permissions.

**Status:** Partially verified.

### A03:2021 — Injection

**Finding:** No SQL injection vulnerability was identified in the reviewed queries.

**Files reviewed:**
- `login.php`
- `register.php`
- `change-email.php`
- `records/index.php`
- `records/view.php`

The reviewed queries use PDO prepared statements and bound parameters.

**Risk:** No SQL injection issue was found in these specific queries. The entire project has not been exhaustively reviewed.

**Recommendation:**
- Continue using prepared statements.
- Never concatenate user-controlled values into SQL statements.
- Review additional queries before deployment.

**Status:** No finding in reviewed code.

### A04:2021 — Insecure Design

**Finding:** Authentication and account-abuse protections need further review.

**Files:** `login.php`, `register.php`, `logout.php`, `dashboard.php`

Observations:
- Login uses a failed-attempt counter and temporary account lockout.
- Registration requires a minimum password length of eight characters.
- Registration and logout forms do not show CSRF token validation in the reviewed code.

**Risk:** Account lockout may be abused to deny legitimate users access. The current password policy and abuse protections may not be sufficient for a public-facing application.

**Recommendation:**
- Consider rate limiting that does not rely only on account lockout.
- Review password policy requirements.
- Add appropriate CSRF protections.
- Perform a broader threat-model review.

**Status:** Further review required.

### A05:2021 — Security Misconfiguration

**Finding 1: Debug error display is enabled.**

Files:
- `records/index.php`, lines 3–4
- `records/view.php`, lines 2–4

Both pages enable PHP error display.

**Risk:** Error messages may reveal internal paths, database information, and implementation details.

**Recommendation:** Disable displayed errors in production and log technical details privately.

**Status:** Confirmed.

**Finding 2: Database configuration is inside the web root.**

File: `config.php`

Lines 4–7 contain database connection settings. Lines 26–28 expose the PDO exception message.

**Risk:** Configuration details and internal database errors may be exposed through server misconfiguration or application errors.

The reviewed credentials were local XAMPP defaults; this audit did not establish that a real production password was exposed.

**Recommendation:**
- Move configuration outside the public web directory.
- Use environment variables for production credentials.
- Show users a generic database error.
- Log technical details privately.
- Use a least-privilege database account.

**Status:** Confirmed configuration concern.

**Finding 3: HSTS is configured for local HTTP testing.**

File: `includes/auth.php`  
Line: 25

```php
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
```

**Risk:** The application was tested using `http://localhost`. This does not verify that HSTS works correctly on a production HTTPS domain.

**Recommendation:** Configure HTTPS in production and send HSTS over HTTPS. Enable `includeSubDomains` only when all affected subdomains support HTTPS.

**Status:** Header observed; production HTTPS behavior not verified.

**Finding 4: Session ID is displayed on the dashboard.**

File: `dashboard.php`  
Line: 21

The dashboard displays:

```php
session_id()
```

**Risk:** Session IDs are sensitive. Displaying them unnecessarily increases the possibility of session disclosure.

**Recommendation:** Remove the session ID from the dashboard.

**Status:** Confirmed.

### A06:2021 — Vulnerable and Outdated Components

**Finding:** Third-party dependency inventory is incomplete.

The project inventory did not show `vendor` or `node_modules` directories. However, the complete dependency-manifest search results were not supplied.

**Risk:** Outdated or vulnerable third-party packages cannot be ruled out without checking dependency manifests and versions.

**Recommendation:**
- Check for `composer.json` and `composer.lock`.
- Check for `package.json` and lockfiles.
- Inventory third-party libraries.
- Update unsupported or vulnerable packages.

If no third-party dependencies exist, document that result.

**Status:** Not fully verified.

### A07:2021 — Identification and Authentication Failures

**Finding:** Session ID is unnecessarily exposed.

File: `dashboard.php`  
Line: 21

The dashboard displays the current session ID.

**Risk:** If someone obtains a valid session identifier, they may be able to impersonate the user while that session remains active.

**Recommendation:**
- Remove `session_id()` from the dashboard.
- Keep `session_regenerate_id(true)` after successful login.
- Maintain secure session cookie settings.
- Never display session identifiers to users.

**Positive controls:**
- Password verification uses `password_verify()`.
- Successful login regenerates the session ID.
- Session cookie protections are configured.

**Status:** Confirmed finding; complete session configuration review remains pending.

### A08:2021 — Software and Data Integrity Failures

**Finding:** Database configuration is tracked by Git.

Files:
- `config.php`
- `.gitignore`

Evidence:
- `git ls-files` showed that `config.php` is tracked.
- `git log` showed that `config.php` exists in the initial commit.
- `.gitignore` was empty when checked.

**Risk:** Configuration files may be unintentionally shared or deployed with the wrong environment settings. Adding a `.gitignore` rule does not automatically remove a file already tracked by Git.

**Recommendation:**
- Move sensitive configuration outside the repository.
- Add appropriate ignore rules.
- Remove the existing configuration file from Git tracking.
- Review Git history before sharing the repository.
- Rotate any real credentials that were committed.

**Status:** Confirmed tracking concern.

### A09:2021 — Security Logging and Monitoring Failures

**Finding:** Dedicated security-event logging was not identified in the reviewed code.

Files reviewed:
- `login.php`
- `logout.php`
- `register.php`
- `change-email.php`

**Risk:** Suspicious login attempts and important account changes may be difficult to investigate without appropriate security logs.

**Recommendation:**
- Log repeated failed login attempts.
- Log important account changes.
- Protect logs against unauthorized access.
- Never log passwords, session IDs, or CSRF tokens.

**Status:** Not fully verified across the project.

### A10:2021 — Server-Side Request Forgery (SSRF)

**Finding:** SSRF exposure was not established.

No server-side URL-fetching functionality was identified in the reviewed code excerpts.

**Risk:** The entire project has not been checked for user-controlled server-side requests.

**Recommendation:**
- Review the project for cURL, URL-based `file_get_contents()`, HTTP clients, and similar features.
- If such functionality exists, validate and allowlist destinations.
- Block requests to private, loopback, link-local, and cloud metadata addresses.
- Validate redirects and resolved IP addresses.

**Status:** Not verified.

## 3. Secrets and Git Repository Review

| Check | Result |
|---|---|
| `config.php` inside web root | Yes |
| `config.php` tracked by Git | Yes |
| `config.php` in Git history | Yes |
| `.gitignore` tracked | Yes |
| `.gitignore` content when checked | Empty |
| Real production credentials exposed | Not established |
| Secret rotation required | Only if real credentials were committed |

**Important:** Adding `config.php` to `.gitignore` does not erase its previous Git history. Review repository history before publishing or sharing the project.

## 4. Recommended Fixes

1. Remove the displayed session ID from `dashboard.php`.
2. Disable PHP error display in the record pages for production.
3. Remove or isolate `view-vulnerable.php` from deployed application access.
4. Move database configuration outside the web root.
5. Replace raw database exception output with a generic error and private logging.
6. Remove `config.php` from Git tracking and add appropriate ignore rules.
7. Verify production HTTPS and HSTS configuration.
8. Complete dependency, logging, and SSRF reviews.

## 5. Remaining Verification

The following checks were not completed with the evidence available:

- Complete `includes/auth.php` review.
- Complete `schema.sql` review.
- Composer/npm dependency inventory.
- Final Git working-tree and tracked-file review.
- Full-project security logging review.
- Full-project SSRF review.

These items are marked **Not verified**, not secure.

## 6. Conclusion

The Week 16 application demonstrates several important security practices, including password hashing, prepared statements, session regeneration, owner-scoped record queries, CSRF validation for email changes, and security response headers.

The audit also identified areas requiring improvement, particularly session ID exposure, debug error display, database configuration placement, Git tracking, and the vulnerable demonstration endpoint.

The project should address the confirmed findings and complete the remaining checks before production deployment.

**Overall status: Audit report completed using available evidence. Further verification and remediation are required before deployment.**
