# Module 3 Invoice Draft/Submit Workflow Fix

This update fixes the vendor invoice workflow so it matches the Delivery Order draft flow.

## Fixed behaviour

1. Vendor can create invoice as Draft or Submit for Review.
2. Draft invoices can be reopened using Continue Draft.
3. On the draft edit page, vendor has two actions:
   - Save as Draft
   - Submit for Review
4. Vendor cannot manually change invoice status to Finance Review, Approved, Rejected, or Paid.
5. Submitted invoices are no longer editable by vendor.
6. Finance Review, Approved, Rejected, and Paid are reserved for Module 4/admin workflow.
7. When submitting a draft, Proof of Delivery is required unless the draft already has an uploaded proof file.

## Updated files

- app/Http/Controllers/InvoiceController.php
- app/Models/Invoice.php
- resources/views/Module_3/invoice_edit.blade.php
- resources/views/Module_3/invoice_list.blade.php
- resources/views/Module_3/invoice_show.blade.php
