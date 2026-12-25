<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExchangeSession extends Model
{
    protected $fillable = [
        'exchange_request_id',
        'session_date',
        'session_time',
        'meeting_method',
        'meeting_details',
        'requester_confirmed',
        'owner_confirmed',
        'status',
    ];

    public function casts(): array{
        return [
            'session_date' => 'date',
            'requester_confirmed' => 'boolean',
            'owner_confirmed' => 'boolean'
        ];
    }
    
    public function exchangeRequest(): BelongsTo {
        return $this->belongsTo(ExchangeRequest::class);
    }
}
