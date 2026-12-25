<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Notifications\BrandedPasswordReset;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'user_type'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'registration_otp_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function restaurantProfile(): HasOne
    {
        return $this->hasOne(Restaurant::class);
    }

    public function ngoProfile(): HasOne
    {
        return $this->hasOne(Ngo::class);
    }

    public function surplusFoods(): HasMany
    {
        return $this->hasMany(SurplusFood::class, 'restaurant_id');
    }

    public function foodRequests(): HasMany
    {
        return $this->hasMany(FoodRequest::class, 'organization_id');
    }

    public function sendPasswordResetNotification(mixed $token): void
    {
        $this->notify(new BrandedPasswordReset($token));
    }
}
