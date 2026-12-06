# Second Volt integration tests

Scope: Khánh's application form, server-side submission handler, EOI schema,
and group integration/security QA. OpenAI Codex assisted with these tests and
documentation; see the acknowledgement in the repository README.

## Run

Start MySQL in XAMPP. From the repository root, run in PowerShell:

```powershell
& "C:\xampp\php\php.exe" -d "extension_dir=C:/xampp/php/ext" -d "browscap=C:/xampp/php/extras/browscap.ini" tests/eoi.php
```

PHP needs mysqli and mbstring. The test uses the host, user and password in
`project2/settings.php`, creates a randomly named `eoi_qa_*` database, copies the
PHP pages/includes to a temporary directory, and starts a temporary server on
127.0.0.1:8099. Leave that port free. The account must be able to create/drop the
test database. The test removes its server, files and database when finished.
It does not change the `secondvolt` database or the project's settings.

## Integrated site, 6 December 2026

All 74 checks passed on 6 December 2026. Run the command above with PHP 8 and XAMPP. The suite also checks the search endpoint, database-backed About page and manager link. It submits two applications through Apply, checks manager access and filters, changes status, checks deletion confirmation and verifies logout. All deletion tests run in the disposable database.

The optional --manager-review flag runs a historical diagnostic against an old branch. Omit it when checking the integrated site.

## Earlier baseline, 24 November 2026

Environment: PHP 8.3.36 and MariaDB 10.11.16.
Apply/EOI and jobs: **55 checks, 0 failures** in the final combined run.
Jobs source: main at `744a225` (Cường's merged `4ff93dc`).

| Area | Verified result |
| --- | --- |
| SQL import | Complete schema with 17 columns |
| Form | Local POST action, novalidate, current date help, accurate submission notice |
| Direct access | GET redirects to Apply (302) |
| Validation | Missing/invalid fields, wrong dates, future DOB, long text, invalid types, invalid UTF-8 and skill manipulation return 422 without inserting |
| State/postcode | All prefixes in the supplied course mapping accepted; mismatches rejected |
| Save | Missing EOI table is created; a valid submission returns its actual generated ID, correct DOB/skill flags, and status New |
| SQL injection | SQL-like content remains data after Canvas sanitisation; the table and previous row remain intact |
| XSS in this handler | Script in names is rejected; script text in other skills is not reflected as executable HTML |
| Canvas sanitisation | trim and stripslashes run before validation; output is HTML-escaped; literal unescaped quotes remain data |
| Database error | HTTP 500 with a friendly message; database name and stack trace are not exposed |
| Jobs integration | Both seeded jobs render; reference search returns the matching job |
| Jobs security | SQL injection, reflected/stored script, wildcard escaping and array query tested; no table damage; friendly DB error |

The earlier run fixed stale form help, malformed other skills, oversized text
and invalid UTF-8. The Canvas audit then confirmed an explicit slash-stripping
requirement. The regression expectation was changed first: 55 checks gave one
failure. Adding stripslashes made that check pass. This intentionally changes
backslash-containing text; it is a coursework rule, not the SQL-injection defence.
Prepared statements provide that defence. No HTML pre-escaping is applied to DB
values; escape when rendering them.

## Integration boundary

The state/postcode mapping follows the supplied coursework table, including
ACT starting with 0; it is not a complete Australian postal-address validator.

Free text is stored as text, not pre-escaped HTML. Any management page that later
displays EOI fields must use `htmlspecialchars($value, ENT_QUOTES, "UTF-8")`.
