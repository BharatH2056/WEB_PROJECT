# Release 3 verification

Test environment was Linux, PHP 8.4 with PDO, MariaDB 11.8 on a non-default TCP port, SQLite and Chromium.

- Installer reproduced 1045 using an incorrect password. The next test succeeded with the correct credentials on port 3339. Installation then created the schema and administrator.
- HTTP smoke tests against MariaDB covered account creation, login, both roles, duplicate applications, rejection, reapplication, approval, profile changes, immutable snapshots, partial payments, retries, overpayment rejection, historic balances, leave overlap, review, unauthorized receipt access and CSRF rejection.
- Chromium practice flow exercised the role selector, search, calendar range, payment confirmation and receipt, student details, registrar review, and a five-step application with draft restoration. Eight student views were checked at 320, 390, 768, 1024 and 1440 CSS pixels. Wide tables scroll within their containers.
- The Windows desktop launchers, physical phones, live hosting, printer hardware and concurrent database writers were not tested. No public deployment is included.

## Repeatable HTTP smoke test

Use a separate disposable copy and an empty test MySQL database only. Use SETUP.bat to create the registrar office@example.com with a disposable password. Stop the launcher. From the project root run the following with PHP available on PATH.

    php -S 127.0.0.1:8111 -t public

In another terminal set TEST_PASSWORD to that disposable password and run Python 3 from the same directory.

    python tests/smoke.py

The script needs no external Python packages. It assumes the initial course seed, creates records and leaves them in place. Never use real credentials. No runnable default account exists in MySQL.

Release 3 also exercised the PDF receipt export (one A4 page in the sample payment), CSV download, course selection, inline record viewer, draft recovery, mobile drawer and dark theme. The preview board is from Chromium with sample data. Time, sample figures and artwork can vary from the concept. PDF sharing uses the system share panel where available and offers download elsewhere. The local recovery tool is for an administrator with command-line access. The hosted deployment has not been provisioned.
