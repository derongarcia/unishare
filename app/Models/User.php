<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;


use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable // implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    public function skills(): HasMany{
        return $this->hasMany(Skill::class);
    }

    public function exchangeRequests() {
        return $this->hasMany(ExchangeRequest::class, 'requester_id');
    }

    public function givenReviews(): HasMany {
        return $this->hasMany(SkillReview::class, 'reviewer_id');
    }

    public function receivedReviews(): HasMany {
        return $this->hasMany(SkillReview::class, 'reviewee_id');
    }

        public function receivedBorrowReviews(): HasMany{
            return $this->hasMany(BorrowReview::class, 'reviewee_id');
        }

    public function isAdmin():bool{
        return $this->role === 'admin';
    }

    public function profile():HasOne{
        return $this->hasOne(Profile::class);
    }

    public function items(): HasMany{
        return $this->hasMany(Item::class);
    }

    public function borrowRequests(): HasMany{
        return $this->hasMany(BorrowRequest::class, 'borrower_id');
    }

    public function transactions(): HasMany{
        return $this->hasMany(Transaction::class);
    }

}
