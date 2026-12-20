# CampusCore

A college portal for student admissions, fee records and leave requests. Students can apply for courses, follow decisions, update their profile and download receipts. Registrars review applications, maintain courses and inspect payment history. Payments are simulated.

[Open the hosted portal](https://campuscore-portal-o0qa.netlify.app/)

## Run locally on Windows

1. Install XAMPP with PHP 8.1 or later. Keep the project outside the Apache document root.
2. Run `DEMO.bat` to explore with sample accounts and SQLite. For MySQL, start MySQL in XAMPP and run `SETUP.bat` with an empty database.
3. For subsequent MySQL sessions run `START.bat`. Keep the terminal open while using the portal.

See [setup instructions](README.txt) and [testing notes](docs/TESTING.md).

## Source layout

| Folder | Purpose |
| --- | --- |
| app | Local PHP application, views and request handlers |
| public | Local web root, JavaScript, CSS and images |
| database | MySQL and SQLite schema scripts |
| tests | Local integration checks |
| online/web | Netlify assets and proxy rules |
| online/vercel | Hosted PHP application with database-backed sessions and photos |
| online/transfer | One-time migration utility for an empty cloud database |

## Hosted installation

Read the [migration notes](online/transfer/README.txt). Set the database credentials in your hosting dashboard. Replace the proxy destination in `online/web/_redirects` with your own backend before deploying. Only publish the web assets to Netlify.

Keep local credentials, real student data and uploaded photos out of Git. The local and cloud databases are independent after migration.
