<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'customer';

    protected $primaryKey = 'userID';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'username',
        'password',
        'email',
        'phoneNum',
        'role',
        'status',
        'lastLogin',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'lastLogin' => 'datetime',
        ];
    }

    public function deliveryOrders()
    {
        return $this->hasMany(DeliveryOrder::class, 'userID', 'userID');
    }


    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'userID', 'userID');
    }
}
