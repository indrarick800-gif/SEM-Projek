<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorMaster extends Model
{
    protected $connection = 'vendor_master';

    protected $table = 'vendor_master';

    protected $primaryKey = 'supplierID';

    public $timestamps = false;

    protected $fillable = [
        'supplierName',
        'billingAddress',
        'vendorNumber',
        'contactPerson',
        'phoneNum',
        'email',
        'status',
        'inactiveDate',
        'companyName',
    ];

    protected $appends = [
        'supplierCompRegNo',
        'supplierCompName',
        'supplierCtcNo',
        'supplierCtcPerson',
        'supplierEmailAdd',
        'supplierExpiredDate',
        'supplierCtcStatus',
    ];

    protected function casts(): array
    {
        return [
            'inactiveDate' => 'datetime',
        ];
    }

    public function getSupplierCompRegNoAttribute(): ?string
    {
        return $this->attributes['vendorNumber'] ?? null;
    }

    public function getSupplierCompNameAttribute(): ?string
    {
        return $this->attributes['companyName']
            ?? $this->attributes['supplierName']
            ?? null;
    }

    public function getSupplierCtcNoAttribute(): ?string
    {
        return $this->attributes['phoneNum'] ?? null;
    }

    public function getSupplierCtcPersonAttribute(): ?string
    {
        return $this->attributes['contactPerson'] ?? null;
    }

    public function getSupplierEmailAddAttribute(): ?string
    {
        return $this->attributes['email'] ?? null;
    }

    public function getSupplierExpiredDateAttribute()
    {
        return $this->attributes['inactiveDate'] ?? null;
    }

    public function getSupplierCtcStatusAttribute(): ?string
    {
        return $this->attributes['status'] ?? null;
    }
}
