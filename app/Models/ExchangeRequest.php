<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExchangeRequest extends Model
{
    protected $fillable = [
        'requester_id',
        'skill_id',
        'status',
        'message',
    ];

    public function requester(): BelongsTo {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function skill(): BelongsTo {
        return $this->belongsTo(Skill::class);
    }

    public function session() {
        return $this->hasOne(ExchangeSession::class);
    }

    public function reviews(): HasMany {
        return $this->hasMany(SkillReview::class);
    }
}
