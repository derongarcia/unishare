<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
protected $fillable = [
    'user_id', 'borrow_request_id', 'type', 'direction', 'amount', 'description'
];    

public const TYPES=[
    'payment' => 'Bayar Sewa',
    'deposit' => 'Deposit',
    'income' => 'Pendapatan',
    'refund' => 'Deposit Kembali',
];

public function casts(): array{
    return ['amount' => 'integer'];
}

public function user():BelongsTo{
    return $this->belongsTo(user::class);
    }
    
public function borrowRequest():BelongsTo{
    return $this->belongsTo(borrowRequest::class);
}

public function isIncome(): bool{
    return $this->direction === 'in';
}

public function typeLabel(): string{
    return self::TYPES[$this->type] ?? $this->type;
}

public function amountLabel(): string{
    return ($this->isIncome() ? '+' : '-').item::rupiah($this->amount);
}
}
