CAMPUSCORE 3.1 | Updating from version 3
Stop the running portal with Ctrl+C and back up your existing folder.
For the small update, copy the included app and public folders into the folder
containing START.bat. Merge folders and replace matching files. Keep app/local.php.
For the full download, extract separately and copy your existing app/local.php
into the new app folder. Keep any existing app/photos folder with it.
Start MySQL, run START.bat and refresh with Ctrl+F5. No database changes needed.
Use the avatar menu > Profile photo > Upload photo. Crop and save.
Back up app/photos with your database. Photos are stored locally.

CAMPUSCORE 3  |  College management and student services
Windows • Extract all files before starting. Use a new folder outside htdocs.

TRY IT FIRST
1. Double-click DEMO.bat. The launcher opens your default browser.
   If it does not, copy the URL printed in the black window.
2. Select Demo Student (enrolled), Maya Sen (applicant) or Registrar.
   Use the top-right avatar and Switch account to see the other side of an approval.
3. Keep the terminal open. Stop with Ctrl+C. No MySQL service or login
   is needed for this mode. It uses XAMPP PHP and a separate SQLite file.
   Do not use personal information in practice mode.

FOR YOUR ASSIGNMENT — MYSQL
1. Start MySQL in XAMPP. Note the port beside MySQL. Start SETUP.bat.
   The private setup URL is printed in that window. Do not share it.
2. In the browser check the MySQL port and user. Use your local MySQL
   password. A fresh XAMPP installation often uses root with no password.
   Click Test connection. The test does not modify data.
3. For a fresh installation keep campuscore_v2 as the database. If that
   already belongs to a different project use another empty database.
   Re-enter the database password if needed. Set a registrar email and
   a new portal password of at least 8 characters. Click Connect & open.
4. Use Create account to register your student. Open the same base address
   in an incognito window and sign in as the registrar. No demo accounts
   or transactions are copied into MySQL.
5. On later visits start MySQL and run START.bat. The launcher selects a
   free port starting at 8088. The practice launcher starts at 8090.
   Stop each process with Ctrl+C when done. Apache is optional.

ERROR 1045
This means a database server refused the supplied login. Check that XAMPP
MySQL is running and that the port on the setup screen matches its port.
A separate MySQL service may already occupy 3306. Use the account for
the correct service, not your registrar login. Changing the portal password
will not change the database password. No password is reset by these scripts.
If blocked, DEMO.bat works independently while you locate those credentials.

OTHER SETUP NOTES
Use PHP 8.1+ with PDO MySQL. DEMO.bat also needs PDO SQLite. It tries to
load the XAMPP PHP extension for this launch only. If unavailable, enable
extension=pdo_sqlite in your XAMPP php.ini. For a nonstandard XAMPP path
edit START.bat or put php.exe on PATH. Keep all app and database files
outside any web root. Use public/ as the only web-accessible directory.

The private MySQL connection is saved in app/local.php. Do not submit
that file or app/practice.sqlite. Submit the clean original ZIP.
Existing CampusCore v1 or v2 installations can be selected in setup using their original
database name after backup. No migration or reset is required for the
matching CampusCore v1 schema. Do not connect unrelated project databases.

See docs/DEMO.md, docs/TESTING.md, docs/DEPLOYMENT.md and docs/screenshots.

ALREADY RUNNING V2?
Keep the old folder intact. Stop the old terminal. Copy just the private
app\local.php from your working V2 installation into the new app folder,
start MySQL, then run START.bat. If you have no such file, run SETUP.bat
and enter your matching CampusCore database name and MySQL login.
No database reset, reinstall or import is required for the matching schema.
Use the avatar for profile, settings, dark mode and sign out.
On small displays the hamburger opens all pages and the lower bar links
to frequent tasks. Use the bell for notifications.

Account recovery is local and registrar-assisted. The authorized machine
owner can run C:\xampp\php\php.exe recover.php inside the extracted folder
after confirming the person's identity. Give the temporary password privately
and change it immediately in Settings. No email server is included.

The demo student photo is a fictional illustration generated for the example.
Real users display initials. ID stripes are decorative. Payment activities are
simulated. Colours and illustrations follow the Signature mockup. The clean ZIP
excludes local configuration, private records and database backups.
