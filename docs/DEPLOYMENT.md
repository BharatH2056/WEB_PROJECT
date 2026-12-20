# Apache and PHP hosting

Local demonstration is the default. No remote site or hosting account is configured.

## Local Apache option

Use PHP 8.1+ with PDO MySQL and sessions enabled. For an installation in C:/CampusCore, add this to a local Apache configuration, validate the configuration and restart Apache. Run SETUP.bat first and finish browser setup before starting Apache. Visit http://localhost/campuscore/ after starting Apache.

    Alias /campuscore/ "C:/CampusCore/public/"
    <Directory "C:/CampusCore/public">
        Options -Indexes
        DirectoryIndex index.php
        AllowOverride None
        Require local
    </Directory>

## Hosting checklist

1. Create a PHP host and an empty MySQL 8.0.16+ or compatible MariaDB database with utf8mb4. Back up any prior application files and database separately. This is a fresh-install schema, not a migration.
2. Keep app, database and administration scripts outside the served directory. Use public as the document root. Where the root is fixed, put only the contents of public into public_html and keep app as its sibling. Disable directory listing.
3. Import database/install.sql once with an installation account. If CREATE VIEW is unavailable, request that privilege. The balances view is required. Grant the application account only the needed data privileges, including DELETE for expired login attempts.
4. Copy app/local.example.php to private app/local.php with the host-provided DSN and credentials. Never upload the local XAMPP root configuration. Provision the registrar from a private CLI using php admin.php. Keep this script outside the web root. If there is no CLI, provision using a private staging database and transfer the users row with its password hash through a protected database tool.
5. Enable HTTPS and secure session cookies. Disable public PHP error display, restrict server logs, protect backups and configure a private writable session directory. Do not serve this app through the PHP development server on a public network.
6. Verify login, application insert, approval, profile update, receipt retrieval, leave status, mobile navigation and print. Check that app/local.php, SQL and scripts cannot be fetched over HTTP. Record the verified URL and results for submission.
7. To roll back, take the application offline and restore a matched code and database backup. Never run the installer against a different project's schema.

This coursework build uses simulated payments and is intended for fictional records. Public use with real institutional data requires a separate security and privacy review.
