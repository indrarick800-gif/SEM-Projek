# Module 4 File Access and Workflow Fix

## Fixed 403 when opening DO document / proof of delivery

The previous Module 4 review page used direct public URLs such as:

- /storage/module2/do_documents/...
- /storage/module2/proof_documents/...

If `php artisan storage:link` was not created correctly, Laravel routed the request through
the internal storage route and returned 403 Forbidden.

This patch changes Module 4 and Module 2 document buttons to use authenticated controller
routes instead of direct `/storage/...` links.

New routes include:
- module4.do.document
- module4.do.proof
- module2.do-delivering.document
- module2.do-delivering.proof

The controllers now safely locate files from:
- public/storage/...
- storage/app/public/...
- storage/app/...

## Module 4 workflow improvements

- Finance can approve/reject only invoices with status `Finance Review`.
- Finance can mark invoice as paid only when status is `Payment Processing`.
- DO review buttons are hidden after the DO becomes Approved or Rejected.
- Finance action buttons are shown based on the current invoice status.

## Still recommended

Run:

```bash
php artisan storage:link
php artisan optimize:clear
```

However, the new authenticated file routes should work even if the public storage symlink is missing.
