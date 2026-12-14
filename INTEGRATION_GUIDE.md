# KTM eDOIS Module 1 + Module 2 Integration Guide

## Recommended approach

Use **Module 1 (`ktmEdois(M1)`) as the base project** because it already contains the Module 2 controller, models and views. Do not paste the whole Module 1 ZIP over Module 2 without checking conflicts.

The corrected merged project in this archive already contains the required fixes.

## Files added from Module 1

Copy these files/folders into the same paths in the Module 2 project:

- `app/Http/Controllers/AuthController.php`
- `app/Http/Controllers/VendorProfileController.php`
- `app/Http/Controllers/VendorRegistryController.php`
- `app/Http/Controllers/NotificationController.php`
- `app/Http/Middleware/EnsureActiveVendor.php`
- `app/Models/ApiLog.php`
- `app/Models/Notification.php`
- `app/Services/APIMiddleware.php`
- `resources/views/Module_1/`
- `resources/css/login.css`
- `database/migrations/2026_06_18_000000_create_customer_table.php`
- `database/migrations/2026_06_18_000001_create_notification_table.php`
- `database/migrations/2026_06_18_000002_create_apilog_table.php`

## Files that must be replaced or carefully merged

Use the corrected versions included in this project:

- `routes/web.php`
- `bootstrap/app.php`
- `config/auth.php`
- `app/Models/User.php`
- `app/Models/Supplier.php`
- `app/Http/Controllers/DeliveryOrderController.php`
- `resources/views/layouts/vendor_delivery_order_layout.blade.php`
- `resources/views/Module_2/vendor_do_create.blade.php`
- `resources/css/vendor_delivery_order.css`
- `vite.config.js`
- `.env.example`

## Files/folders not to copy from another person's project

Do not overwrite these using your friend's copies:

- `.env`
- `vendor/`
- `node_modules/`
- `storage/`
- `public/storage`
- `public/build/`
- uploaded DO/proof files

Install or generate these locally instead.

## Important fixes already applied

1. Removed routes for the missing `ReviewController`. Add them later only when that module is supplied.
2. Protected Module 2 routes with both `auth:vendor` and `vendor.active`.
3. Changed Module 2 to use `Auth::guard('vendor')->id()` rather than the officer/web guard.
4. Vendors now see only their own Delivery Orders.
5. Vendors can no longer select another supplier when submitting a DO.
6. DO details are restricted to the authenticated supplier.
7. The shared layout now displays separate vendor and KTMB officer navigation.
8. Logout now uses a protected POST request.
9. API log failures no longer prevent login.
10. Migrations now use the real database names: `customer`, `supplier`, `purchaseorder`, `deliveryorder`, `invoice`, `notification`, `auditlog`, and `apilog`.
11. `deliveryorder.userID` is nullable because an officer is assigned after vendor submission.
12. `notification.userID` is nullable for system-generated notifications.
13. Plain-text sample passwords are converted to Laravel hashes.

## Existing database setup

If your `ktm_edois` database is already imported from the provided SQL dump:

```bash
php artisan migrate
php artisan db:seed
```

The migration will create `apilog`, make the required `userID` columns nullable, and fix `supplier.inactiveDate`.

Alternatively, run:

```text
database/sql/module1_module2_integration_patch.sql
```

Do not run both the SQL patch and migration unless necessary. Both are designed to be safe, but one method is enough.

## Fresh database setup

For a new empty database:

1. Create a database named `ktm_edois` in phpMyAdmin.
2. Configure `.env`.
3. Run:

```bash
php artisan migrate:fresh --seed
```

## `.env` example

```env
APP_NAME="KTM eDOIS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ktm_edois
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
```

Use `DB_PORT=3307` instead if that is the MySQL port configured in XAMPP.

## Installation commands

Run inside the project folder:

```bash
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
npm run build
php artisan optimize:clear
php artisan serve
```

Do not run `php artisan key:generate` if you are keeping an existing working `.env` and want to preserve its application key.

## Sample accounts after seeding

### Vendor

- Username: `armand1`
- Password: `armand1`
- Existing PO Number: `PO1`

### KTMB Officer

- Username: `aisyah_officer`
- Password: `officer123`

### Admin

- Username: `faiz_admin`
- Password: `admin123`

### Finance

- Username: `hakim_finance`
- Password: `finance123`

Module 1 currently treats all authenticated `customer` accounts as internal KTMB users. More detailed role middleware can be added when the Admin, Officer and Finance modules are integrated.

## Basic test sequence

1. Open `/login`.
2. Log in as `armand1` with role **Vendor**.
3. Open Delivery Order Status.
4. Submit a DO using PO Number `PO1`.
5. Confirm that it appears only under that vendor.
6. Open Notifications and confirm that a submission notification was created.
7. Log out.
8. Log in as `aisyah_officer` with role **KTMB Officer**.
9. Open Vendor Registry.

## Remaining future-module issue

The original projects contain route ideas for assignment, review, finance approval, reporting and audit management, but no `ReviewController` or corresponding views are supplied. Those routes must remain disabled until that module is added.
