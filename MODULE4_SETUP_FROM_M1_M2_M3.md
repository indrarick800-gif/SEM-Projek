# Module 4 Installation for Integrated Module 1 + 2 + 3 Project

This package starts from your working `ktmEdoisIntegrated_M1_M2_M3` Laravel project and adds **Module 4: Internal Review & Approval Workflow**.

## Module 4 scope

Module 4 allows KTM officers to:

- review Delivery Orders and invoices,
- assign reviewers,
- approve or reject Delivery Orders,
- forward approved DO-linked invoices to Finance,
- allow Finance to approve/reject invoices and mark them as paid,
- send email/system notifications when status changes,
- record all actions in the system audit log.

## Files added/updated

Copy these folders/files into your Laravel project root:

```text
app/Http/Controllers/ReviewController.php
app/Services/NotificationService.php
app/Models/AuditLog.php
app/Models/Notification.php
app/Models/DeliveryOrder.php
resources/views/Module_4/
resources/views/layouts/module4_layout.blade.php
database/migrations/2026_06_24_000004_add_module4_support_columns.php
routes/web.php
MODULE4_DATABASE_PATCH.sql
```

## Database setup

If you use migrations:

```bash
php artisan migrate
```

If migration fails or you prefer phpMyAdmin, import:

```text
MODULE4_DATABASE_PATCH.sql
```

This adds Module 4 support columns to `auditlog` and `notification`, and expands status columns for invoice/DO workflow.

## .env settings

For development, use log mail first:

```env
EMAIL_NOTIFICATIONS_ENABLED=false
MAIL_MAILER=log
```

When SMTP is ready:

```env
EMAIL_NOTIFICATIONS_ENABLED=true
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-google-app-password
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="KTM eDOIS"
```

## Run commands

```bash
composer dump-autoload
php artisan optimize:clear
php artisan migrate
php artisan storage:link
php artisan serve
```

## Module 4 URLs

```text
/module4
/module4/admin/dashboard
/module4/officer/tasks
/module4/finance/invoices
/module4/notifications
/module4/audit-log
```

## Login users from your SQL

```text
Admin:   faiz_admin
Officer: aisyah_officer
Finance: hakim_finance
```

Use the passwords already configured in your working database.

## Important

Do not run:

```bash
php artisan migrate:fresh
```

It may delete your working Module 1, 2, and 3 database.
