# Pickleball Court Booking System

A modern, production-ready booking platform for pickleball courts, built with **CodeIgniter 4**, **MySQL**, **Bootstrap 5** and **jQuery/AJAX**. Guests can book a court in under a minute with no account required; managers get a full Admin Portal for courts, pricing, bookings, calendar, customers and reports.

The system's core guarantee is **no double booking, ever** - even under concurrent requests - enforced with database transactions and `SELECT ... FOR UPDATE` row locking (see [Concurrency Design](#5-concurrency-design) below).

---

## 1. Requirements

* PHP **8.2+** (8.3 recommended) with extensions: `mysqli`, `intl`, `mbstring`, `json`, `curl`
  * `gd` is required for automatic image resizing (Module 3). Most XAMPP/standard PHP installs ship with it enabled - if the exact machine you deploy to has it disabled, enable it in `php.ini` (`extension=gd`).
* MySQL 8 / MariaDB 10.4+
* Composer 2
* A web server (Apache/XAMPP `htdocs`, Nginx, or the built-in `php spark serve`)

---

## 2. Installation

```bash
# 1. Install PHP dependencies (a local composer.phar is bundled in this repo
#    if you don't have Composer installed globally - use `php composer.phar`
#    instead of `composer` below in that case)
composer install

# 2. Copy the environment file and edit it for your machine
cp .env.example .env
```

Edit `.env` and set your database credentials:

```
database.default.hostname = localhost
database.default.database = pickleball_booking
database.default.username = root
database.default.password =
```

```bash
# 3. Create the database (or create it manually via phpMyAdmin/mysql client)
mysql -u root -e "CREATE DATABASE pickleball_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
# a matching *_test database is also useful if you plan to run the test suite:
mysql -u root -e "CREATE DATABASE pickleball_booking_test CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

# 4. Run migrations
php spark migrate --all

# 5. (Recommended) Seed sample data - admin accounts, courts, pricing rules,
#    customers and a realistic spread of past/future bookings
php spark db:seed DatabaseSeeder

# 6. Start the dev server
php spark serve
```

Visit **http://localhost:8080/** for the guest site and **http://localhost:8080/admin/login** for the Admin Portal.

### Deploying under Apache/XAMPP instead of `spark serve`

Point your Apache vhost (or `htdocs/<folder>`) document root at the `public/` directory, then set `app.baseURL` in `.env` to match, e.g. `http://localhost/booking/public/`.

### Default seeded accounts

| Role        | Username  | Password        |
|-------------|-----------|------------------|
| Super Admin | `admin`   | `Admin@12345`    |
| Manager     | `manager` | `Manager@12345`  |
| Staff       | `staff`   | `Staff@12345`    |

**Change these immediately in any non-local environment** (Admin Portal → Change Password, or create new accounts under Admin Accounts and disable the seeded ones).

### Admin roles & permissions

The Admin Portal has three roles (`admins.role`), enforced both by hiding sidebar links and, more importantly, by the `adminauth` route filter in `app/Config/Routes.php` (so a restricted page can't be reached just by typing the URL):

| Module | Super Admin | Manager | Staff |
|---|:---:|:---:|:---:|
| Dashboard | ✅ | ✅ | ✅ |
| Bookings (create/edit/cancel/check-in/check-out) | ✅ | ✅ | ✅ |
| Calendar | ✅ | ✅ | ✅ |
| Recurring Bookings | ✅ | ✅ | ✅ |
| Court Blocking | ✅ | ✅ | ✅ |
| Customers (incl. blacklist) | ✅ | ✅ | ✅ |
| Courts & Court Images | ✅ | ✅ | ❌ |
| Pricing | ✅ | ✅ | ❌ |
| Coupons | ✅ | ✅ | ❌ |
| Reports & exports | ✅ | ✅ | ❌ |
| Audit Log | ✅ | ✅ | ❌ |
| System Settings | ✅ | ✅ | ❌ |
| Admin Accounts | ✅ | ❌ | ❌ |

Staff accounts are meant for front-desk/day-to-day court operations (taking bookings, checking customers in/out, blocking a court for cleaning) without exposing pricing, reports, or system configuration. `can_override_conflict` (permission to double-book past a conflict) is a separate per-admin flag, independent of role - grant it to any account, including Staff, from Admin Accounts.

---

## 3. Running Tests

```bash
composer install   # includes dev dependencies (PHPUnit, Faker)
cp phpunit.dist.xml phpunit.xml   # already done if you cloned this repo as-is
php vendor/bin/phpunit
```

Tests use the `database.tests.*` connection from `.env` (defaults to `pickleball_booking_test`) and run inside rolled-back transactions, so they never pollute your dev data. Key coverage:

* `tests/database/BookingConcurrencyTest.php` - overlap rejection, adjacent slots, cancellation freeing a slot, booking-number uniqueness/format, past-date rejection, court-block enforcement, manager override, guest cancellation cutoff.
* `tests/unit/PricingServiceTest.php` - server-side price calculation, including the peak/off-peak boundary-crossing example from the spec.
* `tests/unit/RecurringBookingServiceTest.php` - daily/weekly/monthly occurrence generation.

---

## 4. Project Structure

```
app/
  Config/            CI4 configuration (App, Database, Filters, Routes, Booking.php for app-specific env settings)
  Controllers/
    Admin/           Admin Portal controllers (dashboard, courts, pricing, bookings, calendar, ...)
    Api/             REST API controllers (Section 6 of the SRS)
    *.php            Guest-facing frontend controllers (Home, CourtController, BookingController, ...)
  Services/          Business logic layer (BookingService, PricingService, AvailabilityService, ...)
  Repositories/       Data-access layer wrapping Models (Repository Pattern)
  Models/            CodeIgniter Models (one per table, soft deletes where appropriate)
  Filters/           AdminAuthFilter, GuestOnlyFilter, LoginThrottleFilter
  Database/
    Migrations/      All 15 migrations (run in order, see below)
    Seeds/           DatabaseSeeder + individual seeders
  Views/
    layouts/         admin.php and frontend.php shared layouts
    admin/           Admin Portal views (one folder per module)
    frontend/        Guest-facing views
public/
  assets/            CSS/JS (no build step - Bootstrap 5/jQuery/DataTables/Select2/FullCalendar/Chart.js via CDN)
  assets/uploads/courts/   Uploaded + resized court images
tests/
  database/          DB-backed feature tests (transactional)
  unit/              Pure logic unit tests
```

### Architecture

Strict layering per the SRS: **Controller → Service → Repository → Model**. Controllers stay thin (validation + calling a service + returning a view/JSON); all business rules (pricing calculation, overlap detection, booking-number generation, cancellation policy) live in `app/Services`; all SQL lives behind `app/Repositories`, which wrap CodeIgniter Models.

---

## 5. Concurrency Design

This is the most important part of the system (Module 9 of the spec) and deserves an explicit note for anyone extending it.

**Flow:**

1. A guest selects a slot on the booking page → the frontend calls `POST /api/booking/hold`.
2. `BookingLockService::hold()` opens a DB transaction, then in sequence:
   - Confirms the court is `active` (not under maintenance/disabled).
   - `SELECT ... FOR UPDATE` on `court_blocks` for that court/date/time range.
   - `SELECT ... FOR UPDATE` on `bookings` for overlapping active bookings.
   - `SELECT ... FOR UPDATE` on `booking_locks` for overlapping non-expired locks.
   - If all clear, inserts a `booking_locks` row with a 5-minute expiry (`booking.lockDurationMinutes` in `.env`) and commits.
3. While the lock is held, any other request for the same/overlapping slot fails the `FOR UPDATE` check above (or, under true concurrency, blocks on the row lock until this transaction commits, then re-checks and correctly fails).
4. The guest submits the booking form → `POST /api/booking` → `BookingService::createBooking()` repeats the same locked checks (defense in depth - the lock alone is not trusted), computes the price server-side (`PricingService`, Business Rule #9), atomically allocates the next sequential booking number (`booking_sequences` table, `INSERT ... ON DUPLICATE KEY UPDATE` + `FOR UPDATE`), inserts the booking, deletes the lock, and commits.
5. If the lock expires (5 minutes) before step 4, the guest is prompted to pick a slot again; a background job/cron (see `expireStaleBookings()`) can also mark long-pending bookings as `expired`.

Because every check happens inside one transaction against InnoDB row locks, this guarantee holds regardless of how many application servers/PHP-FPM workers are running - it does **not** depend on session state, application-level locks, or a single-process assumption.

Managers with `can_override_conflict = 1` may bypass the overlap check (never the maintenance/block check) when creating or editing a booking; the resulting row is flagged `conflict_overridden = 1` and logged to the audit log.

---

## 6. REST API (Section 6)

All endpoints are under `/api` and return JSON `{ success, message, ...data }`. CSRF protection is disabled for this group (typical for a REST API); rate limiting and auth still apply where noted.

| Method | Endpoint | Notes |
|---|---|---|
| GET | `/api/courts` | Active courts |
| GET | `/api/courts/{id}` | Court detail + images |
| GET | `/api/availability?date=&court_id=` | Slot grid (Module 6) |
| POST | `/api/booking/hold` | Temporary slot lock (Module 9) |
| POST | `/api/booking/release` | Release a held lock |
| POST | `/api/booking` | Create a booking |
| PUT | `/api/booking/{id}` | Update a booking |
| DELETE | `/api/booking/{id}` | Admin-only cancel (session required) |
| POST | `/api/booking/cancel` | Guest cancel via booking_no + phone |
| GET | `/api/booking/search?booking_no=&phone=` | Booking lookup (Module 12) |
| POST | `/api/admin/login` | Session login for API/AJAX clients |
| GET | `/api/dashboard` | Protected - requires an authenticated admin session |

---

## 7. Going to Production

This repo ships configured for local development (`CI_ENVIRONMENT = development` in `.env`, which enables the debug toolbar and verbose errors). Before deploying:

1. Set `CI_ENVIRONMENT = production` in `.env` (disables the debug toolbar/detailed error pages).
2. Set `app.forceGlobalSecureRequests = true` once HTTPS is available, and set a real `app.baseURL`.
3. Change/rotate the seeded `admin` / `manager` passwords (or delete those accounts and create real ones).
4. Set a unique `encryption.key` per environment (already generated for you locally - generate a new one with `php spark key:generate` for other environments).
5. Confirm `gd` (image resize) and `zip` (if you add PhpSpreadsheet) extensions are enabled on the target PHP.
6. Schedule `php spark bookings:cleanup` to run every minute (cron / Windows Task Scheduler) - it purges expired temporary locks and marks stale pending bookings as `expired`.

## 8. Notes & Known Limitations

* **Report export formats**: CSV and PDF (via `dompdf`) are fully implemented. "Excel" export is served as CSV, which Excel opens natively - a true binary `.xlsx` requires the PHP `zip`/`gd` extensions plus `phpoffice/phpspreadsheet`; add it with `composer require phpoffice/phpspreadsheet` and extend `ReportService` if you need native `.xlsx`.
* **Email/SMS notifications, payment gateways (VNPay/MoMo/Stripe), loyalty points, PWA/mobile app** and the rest of Section 12 are explicitly out of scope for this build (Future Enhancements per the spec). The "Forgot Password" flow generates a real reset token and link but surfaces it directly in the UI/logs instead of emailing it, since no mail transport is configured.
* **Holidays**: the `pricing_rules.day_type = 'holiday'` option is keyed off `custom_date`, i.e. you mark specific calendar dates as holidays by adding a holiday-typed rule for that date - there's no separate public-holiday calendar integration.
* Soft deletes are used on `admins`, `customers`, `courts`, and `bookings`.
