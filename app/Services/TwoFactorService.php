<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 11/3/25
 * Time: 2:11 AM
 */

namespace App\Services;

use App\Models\TwoFactorToken;
use App\Notifications\EmailTwoFactorCode;
use Illuminate\Contracts\Auth\Authenticatable as User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class TwoFactorService
{
    const TTL_MINUTES = 10;
    const LENGTH = 6; // 6-digit code

    public function request(User $user, string $ip = null, string $ua = null): void
    {
        // throttle: 5 requests per 10 minutes per user
        $key = "2fa:req:{$user->id}";
        if (RateLimiter::tooManyAttempts($key, 5)) {
            abort(429, 'Too many attempts. Please wait a bit.');
        }
        RateLimiter::hit($key, now()->addMinutes(10));

        // invalidate prior active tokens
        TwoFactorToken::where('user_id', $user->id)->active()->update(['consumed_at' => now()]);

        // generate numeric code
        $code = str_pad((string)random_int(0, 999999), self::LENGTH, '0', STR_PAD_LEFT);

        TwoFactorToken::create([
            'user_id'   => $user->id,
            'code_hash' => Hash::make($code),
            'expires_at'=> now()->addMinutes(self::TTL_MINUTES),
            'ip'        => $ip,
            'ua'        => Str::limit($ua ?? '', 255),
        ]);

        // send email
        $user->notify(new EmailTwoFactorCode($code));
    }

    public function verify(User $user, string $code): bool
    {
        // throttle: 10 attempts per 10 minutes per user
        $key = "2fa:verify:{$user->id}";
        if (RateLimiter::tooManyAttempts($key, 10)) {
            abort(429, 'Too many incorrect codes. Try again later.');
        }

        $token = TwoFactorToken::where('user_id', $user->id)->active()->latest()->first();
        if (!$token) {
            RateLimiter::hit($key, now()->addMinutes(10));
            return false;
        }

        $ok = Hash::check($code, $token->code_hash);
        if ($ok) {
            $token->update(['consumed_at' => now()]);
            RateLimiter::clear($key);
            return true;
        }

        RateLimiter::hit($key, now()->addMinutes(10));
        return false;
    }
}