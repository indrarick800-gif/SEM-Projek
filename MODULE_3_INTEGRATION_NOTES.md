# Module 3 Integration Notes

This project was integrated from:

- `ktmEdoisMerged(5).zip` as the base project containing Module 1 and Module 2.
- `Demo (3)(1).zip` as the Module 3 invoice management source.
- `ktm_edois (4)(1).sql` as the database reference.

## Integrated Module 3 files

- `app/Http/Controllers/InvoiceController.php`
- `app/Models/Invoice.php`
- `resources/views/Module_3/invoice_*.blade.php`
- `public/invoice.css`

## Merged/shared files changed

- `routes/web.php` now includes the vendor-authenticated Module 3 invoice routes.
- `resources/views/layouts/vendor_delivery_order_layout.blade.php` now has an Invoice menu item.
- `app/Models/DeliveryOrder.php`, `app/Models/Supplier.php`, and `app/Models/User.php` now include invoice relationships.

## Important database note

The supplied database currently has no approved Delivery Order rows, so the Create Invoice page will not show eligible DOs until a DO status is changed to `Approved`. Module 3 intentionally only allows invoices for approved Delivery Orders.

## Run checklist

1. Import `ktm_edois (4)(1).sql` into MySQL/MariaDB.
2. Update `.env` database settings if needed.
3. Run `php artisan storage:link` so uploaded proof files can be opened from `public/storage`.
4. Run `php artisan route:list` to confirm Module 3 routes appear.
5. Log in as a vendor and open `/module3/invoices`.
