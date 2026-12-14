<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Notification extends Model
{
    protected $table = 'notification';

    protected $primaryKey = 'notificationID';

    public $timestamps = false;

    protected $fillable = [
        'supplierID',
        'userID',
        'type',
        'content',
        'status',
        'createdAt',
        'recipientEmail',
        'recipientPhone',
        'emailStatus',
        'errorMessage',
        'sentAt',
    ];

    protected $appends = [
        'contentSummary',
    ];

    protected function casts(): array
    {
        return [
            'createdAt' => 'datetime',
            'sentAt' => 'datetime',
        ];
    }

    public function getContentSummaryAttribute(): string
    {
        return Str::limit((string) ($this->content ?? ''), 80);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplierID', 'supplierID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }
}

