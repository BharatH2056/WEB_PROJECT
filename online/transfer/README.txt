CampusCore | Hosted version
The web folder contains Netlify assets and redirects. The vercel folder contains
only the private PHP app and its entry point. Do not upload transfer or your
XAMPP folder as a static site.

1. Back up your local database and app/photos. Stop START.bat, keep MySQL running.
2. Use a fresh, empty hosted MySQL-compatible database with verified TLS.
   The destination must support views, transactions, foreign keys and BLOBs.
   Only migrate data you are authorised to host. Keep credentials private.
3. From the extracted transfer folder, run TRANSFER.bat on Windows with XAMPP.
   Enter the destination password, local folder, cloud connection details and CA.
   The local folder contains START.bat and app/local.php. Use the provider's CA
   or a current trusted CA bundle. Type COPY only after checking the host.
   Tables are created before copying. If it fails, retry on an empty database.
   Verify the counts, especially photos, before switching. No ongoing sync.
4. In Vercel project campuscore-portal-o0qa > Settings > Environment Variables,
   set Production CC_HOST, CC_PORT, CC_DATABASE, CC_USER, CC_PASSWORD.
   Use a dedicated app user with SELECT, INSERT, UPDATE, DELETE privileges.
   For a custom certificate authority set CC_CA_PEM to the CA in PEM format.
   Redeploy production. Test the Netlify URL with student and registrar logins,
   profile photos and sign-out before sharing. Payments remain simulations.
