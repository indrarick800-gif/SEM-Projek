<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'invoice';
    
    protected $primaryKey = 'invoiceID';
    
    public $timestamps = false;

    protected $fillable = [
        'DOID',
        'userID',
        'supplierID',
        'issueDate',
        'subTotal',
        'tax',
        'creditNote',
        'total',
        'status',
        'reason',
        'createdAt',
        'description',
        'invoiceNumber',
        'discount',
        'penalties',
        'proofofDelivery'
    ];

    protected $casts = [
        'issueDate' => 'date',
        'createdAt' => 'date',
        'subTotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'creditNote' => 'decimal:2',
        'total' => 'decimal:2',
        'discount' => 'decimal:2',
        'penalties' => 'decimal:2'
    ];

    // Constants for business rules
    const TAX_RATE = 0.06;      // 6% Service Tax
    const PENALTY_RATE = 0.01;  // 1% Late Penalty

    /**
     * Calculate the late delivery penalty.
     * Penalty is only applied when the vendor selects Yes.
     */
    public static function calculatePenalty(float $subTotal, bool $hasPenalty): float
    {
        return $hasPenalty ? round($subTotal * self::PENALTY_RATE, 2) : 0.00;
    }

    /**
     * Relationships to models from other modules
     */
    public function deliveryOrder()
    {
        return $this->belongsTo(DeliveryOrder::class, 'DOID', 'DOID');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplierID', 'supplierID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    /**
     * Query Scopes for filtering
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'Draft');
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'Submitted');
    }

    public function scopeUnderReview($query)
    {
        return $query->where('status', 'Finance Review');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'Approved');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'Paid');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'Rejected');
    }

    /**
     * Calculate invoice total
     * Formula: Total = SubTotal - Discount - Penalty + Tax
     * Tax = 6% of SubTotal (PO Value)
     * Penalty = 1% of SubTotal only when selected by vendor
     */
    public function calculateTotal()
    {
        // Tax = 6% of subTotal (PO Value)
        $this->tax = $this->subTotal * self::TAX_RATE;
        
        // Total = subTotal - discount - penalty + tax
        $this->total = $this->subTotal 
                       - ($this->discount ?? 0) 
                       - ($this->penalties ?? 0) 
                       + $this->tax;
        
        $this->save();
        
        return $this->total;
    }

    /**
     * Generate invoice number (8 digits)
     * Format: YYYYMM + sequence (e.g., 2025010001)
     */
    public static function generateInvoiceNumber()
    {
        $year = date('Y');
        $month = date('m');
        
        $lastInvoice = self::whereYear('createdAt', $year)
            ->whereMonth('createdAt', $month)
            ->orderBy('invoiceNumber', 'desc')
            ->first();

        if ($lastInvoice && $lastInvoice->invoiceNumber) {
            $sequence = intval(substr($lastInvoice->invoiceNumber, -4)) + 1;
        } else {
            $sequence = 1;
        }

        return intval($year . $month . str_pad($sequence, 4, '0', STR_PAD_LEFT));
    }

    /**
     * Get formatted invoice number with leading zeros
     */
    public function getFormattedInvoiceNumber()
    {
        return str_pad($this->invoiceNumber, 8, '0', STR_PAD_LEFT);
    }

    /**
     * Get status badge class for UI
     */
    public function getStatusBadgeClass()
    {
        $statusMap = [
            'Draft' => 'bg-secondary',
            'Submitted' => 'bg-info text-white',
            'Finance Review' => 'bg-warning text-dark',
            'Approved' => 'bg-success',
            'Paid' => 'bg-primary',
            'Rejected' => 'bg-danger',
        ];

        return $statusMap[$this->status] ?? 'bg-secondary';
    }

    /**
     * Get human-readable status label
     */
    public function getStatusLabel()
    {
        $statusMap = [
            'Draft' => 'Draft',
            'Submitted' => 'Submitted',
            'Finance Review' => 'Under Finance Review',
            'Approved' => 'Approved',
            'Paid' => 'Paid',
            'Rejected' => 'Rejected',
        ];

        return $statusMap[$this->status] ?? $this->status;
    }

    /**
     * Check if invoice is editable by vendor.
     * Vendors can only edit invoices that are still saved as Draft.
     * Submitted and later statuses are handled by Module 4/admin workflow.
     */
    public function isEditable()
    {
        return $this->status === 'Draft';
    }

    /**
     * Get tax rate display
     */
    public function getTaxRateDisplay()
    {
        return (self::TAX_RATE * 100) . '%';
    }
}