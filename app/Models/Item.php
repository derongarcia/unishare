<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
     protected $fillable = [
        'item_category_id', 'name', 'photo', 'condition',
        'price_per_day', 'deposit', 'is_available', 'description', 'rules',
    ];

    protected function casts(): array{
        return [
            'is_available'  => 'boolean',
            'price_per_day' => 'integer',
            'deposit'       => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function rupiah(int $amount): string
    {
        return 'Rp' . number_format($amount, 0, ',', '.');
    }

    public function priceLabel(): string
    {
        return $this->price_per_day === 0 ? 'Gratis' : self::rupiah($this->price_per_day) . ' / hari';
    }

    public function depositLabel(): string
    {
        return $this->deposit === 0 ? 'Tanpa deposit' : self::rupiah($this->deposit);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id');
    }

    public function borrowRequests(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(BorrowRequest::class);
    }

    public function isBooked(): bool
    {
        return $this->borrowRequests()->whereIn('status', ['accepted', 'active'])->exists();
    }
}
