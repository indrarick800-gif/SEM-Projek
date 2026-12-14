<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiLog extends Model
{
    protected $table = 'apilog';

    protected $primaryKey = 'logID';

    public $timestamps = false;

    protected $fillable = [
        'supplierID',
        'apiAction',
        'apiStatus',
        'errorMessage',
        'apiDetails',
        'timestamp',
    ];

    protected function casts(): array
    {
        return [
            'timestamp' => 'datetime',
        ];
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplierID', 'supplierID');
    }
}
