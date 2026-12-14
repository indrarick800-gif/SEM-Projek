<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Supplier extends Authenticatable
{
    protected $table = 'supplier';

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
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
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

    public function getSupplierCompRegNoAttribute(): ?string
    {
        return $this->attributes['vendorNumber'] ?? null;
    }

    public function getSupplierCompNameAttribute(): ?string
    {
        return $this->attributes['companyName'] ?? $this->attributes['supplierName'] ?? null;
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

    public function deliveryOrders()
    {
        return $this->hasMany(DeliveryOrder::class, 'supplierID', 'supplierID');
    }


    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'supplierID', 'supplierID');
    }
}
