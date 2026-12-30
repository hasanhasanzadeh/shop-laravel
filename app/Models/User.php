<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Base\Trait\HasRules;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['first_name', 'last_name', 'mobile', 'gender', 'is_active', 'is_admin', 'birthday', 'national_code', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    protected static array $rules = [
        'first_name' => 'nullable|string|min:3|max:70',
        'last_name' => 'nullable|string|min:3|max:70',
        'gender' => 'nullable|boolean',
        'is_active' => 'nullable|boolean',
        'is_admin' => 'nullable|boolean',
        'birthday' => 'nullable|date_format:Y-m-d',
        'password' => 'nullable|string|min:8|max:64',

        'national_code' => 'nullable|ir_national_id|unique:users,national_code',
        'email' => 'nullable|email|unique:users,email',

    ];

    use HasFactory, Notifiable, HasRules,SoftDeletes, HasApiTokens;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'mobile_verified_at' => 'datetime',
            'birthday' => 'date',
            'password' => 'hashed',
        ];
    }

    public function getGenderLabelAttribute(): string
    {
        return match ($this->gender) {
            0 => 'زن',
            1 => 'مرد',
            default => 'نامشخص',
        };
    }

    public function getFullNameAttribute(): string
    {
        if ($this->first_name && $this->last_name){
            return $this->first_name.' '.$this->last_name;
        }
        return 'کاربر';
    }

    public function getFullNameWithGenderAttribute(): string
    {
        if ($this->gender){
            return $this->gender_label.' '.$this->full_name;
        }
        return $this->full_name;
    }

    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class);
    }
}
