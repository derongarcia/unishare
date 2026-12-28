<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Skill extends Model
{
    protected $fillable = [
        'user_id',
        'skill_name',
        'category',
        'experience_level',
        'skill_to_learn',
        'description',
        'availability',
        'learning_method',
        'is_active'
    ];

    protected function casts(): array{
        return [
            'availability' => 'array',
            'is_active' => 'boolean'
        ];
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
    
    public function exchangeRequests(){
        return $this->hasMany(ExchangeRequest::class);
    }
}
