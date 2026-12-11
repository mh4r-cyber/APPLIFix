# APPLIFix backend setup

Copy the files in this package over your `applifix/` project (same folder structure), then:

```bash
composer install              # only if vendor/ is missing
php artisan migrate:fresh --seed
php artisan serve
```

`migrate:fresh` rebuilds the database from scratch. To keep existing rows, use `php artisan migrate` and skip `--seed`.

## Updating an existing install (read this first)

```bash
php artisan migrate                 # adds service location, decline reason, technician soft-delete, chat
php artisan applifix:clear-demo     # removes the old sample customers / technicians / bookings (real data is kept)
npm run build                       # (or keep `npm run dev` running) so the new styles are compiled
```

`applifix:clear-demo` only deletes the exact sample records the old seeder created
(maria / paolo / liza / jerome / trisha @example.com and ramon / angela / carlos / joel @applifix.test).
Everything else is untouched.

## Fresh install

```bash
php artisan migrate:fresh --seed
```

The seeder now creates **only the administrator account** and no sample data. Customers register themselves and
the admin adds real technicians under **Admin > Technicians**.

| Role  | Email                 | Password   |
|-------|-----------------------|------------|
| Admin | `admin@applifix.test` | `password` |

Change the password after the first sign-in, or set `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` in `.env` before seeding.

## Database

**SQLite (default, zero setup).** `.env` already has `DB_CONNECTION=sqlite`; the file is `database/database.sqlite`.

**MySQL (XAMPP / Laragon).** Create the database, then edit `.env`:

```sql
CREATE DATABASE applifix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=applifix
DB_USERNAME=root
DB_PASSWORD=
```
Then run `php artisan migrate:fresh --seed`.

### Tables

| Table | Purpose |
|---|---|
| `users` | customers and admins (`phone`, `role` = customer / admin) |
| `technicians` | name, phone, email, specialization, `is_verified` |
| `service_requests` | customer, technician, appliance, service type/method, preferred date/slot, description, `status` |
| `request_updates` | one row per status change = the customer timeline |
| `request_attachments` | uploaded photos / PDFs (stored on the private disk) |
| `appointments` | one per request: technician, `start_at`, `end_at`, `status`, `rating` |
| `chat_messages` | customer-service chat, one thread per customer (`customer_id`, `sender_id`, `body`, `read_at`) |
| `password_reset_tokens`, `sessions`, `cache`, `jobs` | Laravel built-ins |

## Authentication

- Register, login (with "remember me" and 5-attempts-per-minute lockout), logout.
- Forgot / reset password. Mail is set to `MAIL_MAILER=log`, so the reset link appears in `storage/logs/laravel.log` until you configure real SMTP.
- `role` is not mass-assignable, so nobody can make themselves admin through a form.
- `/admin/*` is protected by `auth` + `admin` middleware (customers get 403).
- Customers can only see their own requests and appointments (others return 404).

## Notes

- Timezone is now `Asia/Manila` (`APP_TIMEZONE` in `.env` overrides it).
- `service_type` / `service_method` are stored as keys (`repair`, `walk_in`) and the models return the labels the views print ("Repair", "Walk-in").
- Reset-password page added: `resources/views/auth/reset-password.blade.php`.
- Run the tests with `php artisan test`.

## Features added in this update

- **Password eye icon**: the show/hide button now sits on the right of every password field (login, register, reset) and no longer covers the text.
- **Home service location**: choosing *Home Service* asks for a complete address (required), a landmark and an optional GPS pin. Admin and customer see it with an "Open in Maps" link. *Walk-in* hides it.
- **Admin Confirm / Decline on every request**: the request list, the dashboard and the request page show the right button for the current status (Confirm, Decline, Start work, Mark completed).
- **Decline with a reason**: the reason is required, appears on the customer's request page, dashboard and timeline, and is sent to them in the support chat.
- **Technicians**: add, edit and delete. A technician with active requests cannot be deleted until those are reassigned. Deleted technicians keep showing on past jobs.
- **Tracking**: accepts `SR-2026-048`, `2026-048` or just `48`; the page shows progress and the latest note for each open request. Uploaded photos / PDFs can now be opened (owner or admin only).
- **Customer service chat**: customers use *Customer Service* in the sidebar, admins use *Support Chat* (or *Message* on the Users page / request page). Messages refresh every 4 seconds and unread counts show as sidebar badges.
