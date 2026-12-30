<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Random\RandomException;

class Otp extends Model
{
    protected $table='otps';
    protected $fillable = ['user_id','code','used','expired_at'];

    /**
     * @throws RandomException
     */
    public function scopeCreateCode($query, $user)
    {
        $code = $this->code();
        return $query->create([
            'user_id' => $user->id,
            'code' => $code,
            'expired_at' => Carbon::now()->addMinutes((int)config('expired.time_expired_at_activation_code')),
        ]);
    }

    /**
     * @throws RandomException
     */
    private function code(): int
    {
        $digits = (int)config('expired.digits_count');
        $min = 10 ** ($digits - 1);
        $max = (10 ** $digits) - 1;

        do {
            $code = random_int($min, $digits === 1 ? 9 : $max);
            $check_code = static::whereCode($code)->exists();
        } while ($check_code);

        return $code;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
