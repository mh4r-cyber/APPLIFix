# Hosting APPLIFix on InfinityFree

InfinityFree has no SSH, no `artisan`, no Composer, and PHP can only read inside `htdocs`.
This guide works around that. Check the PHP version in your InfinityFree control panel: the app needs PHP 8.2 or newer.

## 1. Prepare on your own computer
```bash
composer install --no-dev      # do NOT add --optimize-autoloader (InfinityFree rejects PHP files over 1 MB)
npm run build                  # creates public/build
```
Check that `vendor/composer/autoload_static.php` is smaller than 1 MB.

## 2. Create the database
InfinityFree client area > your account > **MySQL Databases** > create one. Write down the host (sqlXXX.infinityfree.com), database name, username and password.

## 3. Upload (use FTP, e.g. FileZilla; the File Manager is too limited for `vendor`)
Folder layout inside `htdocs`:
```
htdocs/
  index.php          <- deploy/infinityfree/index.php
  .htaccess          <- deploy/infinityfree/htdocs.htaccess (rename to .htaccess)
  build/             <- from public/build
  favicon.ico, robots.txt ... (everything else that is inside public/)
  laravel/
    .htaccess        <- deploy/infinityfree/laravel-folder.htaccess (rename to .htaccess)
    .env             <- from deploy/infinityfree/env.production.example, filled in
    app/ bootstrap/ config/ database/ resources/ routes/ storage/ vendor/ artisan composer.json ...
```
Do NOT upload: `node_modules`, `.git`, `tests`, `database/database.sqlite`, your local `.env`, the `public` folder itself (its contents go in htdocs).

## 4. Create the tables and your admin account
Open `https://YOUR-SITE/setup/YOUR-SETUP-TOKEN` once. You should see the migrations listed and "Done".
Then **delete the `SETUP_TOKEN` line from `laravel/.env`** so the page disappears.

## 5. HTTPS
Turn on the free SSL certificate in the InfinityFree client area. Then set `APP_URL=https://...` in `.env` and remove the `#` from the two redirect lines in `htdocs/.htaccess`.
The "Pin my current location" button only works over https.

## 6. Test
Register a customer, book a Home Service request, sign in as admin, confirm / decline, add a technician, send a chat message.

## Limits to expect on free hosting
- Emails are not delivered (forgot-password links will not arrive). Customers should be given a new password by you.
- No scheduler or queue worker (the app does not need them).
- Daily hit limits and occasional downtime: fine for a demo or school project, not for a busy shop.
