<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BorrowRequest extends Model
{
    protected $fillable = [
        'item_id', 'start_date', 'end_date', 'days', 'price_per_day', 'deposit', 'total_price', 'status',
    ];

    protected function casts(): array{
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

        // aksi => [boleh dari status apa, berubah jadi status apa, siapa yang boleh]
    public const ACTIONS = [
        'accept'   => ['from' => ['pending'],             'to' => 'accepted',  'by' => 'owner'],
        'reject'   => ['from' => ['pending'],             'to' => 'rejected',  'by' => 'owner'],
        'cancel'   => ['from' => ['pending', 'accepted'], 'to' => 'cancelled', 'by' => 'borrower'],
        'handover' => ['from' => ['accepted'],            'to' => 'active',    'by' => 'owner'],
        'return'   => ['from' => ['active'],              'to' => 'returned',  'by' => 'borrower'],
        'complete' => ['from' => ['returned'],            'to' => 'completed', 'by' => 'owner'],
    ];

    public const ACTION_LABELS = [
        'accept'   => 'Terima',
        'reject'   => 'Tolak',
        'cancel'   => 'Batalkan',
        'handover' => 'Barang Sudah Diserahkan',
        'return'   => 'Saya Sudah Mengembalikan',
        'complete' => 'Barang Diterima Kembali',
    ];

    public const ONGOING = ['pending', 'accepted', 'active', 'returned'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function borrower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'borrower_id');
    }

    public function transactions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function reviews(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(BorrowReview::class);
    }

    // review yang ditulis user tertentu untuk peminjaman tertentu
    public function reviewBy(User $user): ?BorrowReview
    {
        return $this->reviews->firstWhere('reviewer_id', $user->id);
    }

    public function canDo(string $action, User $user): bool
    {
        $rule = self::ACTIONS[$action] ?? null;

        if (! $rule || ! in_array($this->status, $rule['from'])) {
            return false;
        }

        return $rule['by'] === 'owner'
            ? $this->item->user_id === $user->id
            : $this->borrower_id === $user->id;
    }

    public function totalWithDeposit(): int
    {
        return $this->total_price + $this->deposit;
    }

    public function isOverdue(): bool
    {
        return $this->status === 'active' && $this->end_date->isPast() && ! $this->end_date->isToday();
    }

    
}