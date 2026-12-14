<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'auditlog';

    protected $primaryKey = 'logID';

    public $timestamps = false;

    protected $fillable = [
        'userID',
        'username',
        'module',
        'action',
        'description',
        'affectedRecord',
        'status',
        'timeStamp',
    ];

    protected function casts(): array
    {
        return [
            'timeStamp' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }
}
