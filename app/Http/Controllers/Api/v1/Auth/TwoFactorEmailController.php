<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TwoFactorService;

class TwoFactorEmailController extends Controller
{
    public function __construct(private TwoFactorService $svc) {}

    // POST /api/v1/auth/2fa/request
    public function requestCode(Request $request)
    {
        $user = $request->user();
        $this->svc->request($user, $request->ip(), $request->userAgent());

        return response()->json(['status' => 'sent']);
    }

    // POST /api/v1/auth/2fa/verify
    public function verify(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = $request->user();
        if ($this->svc->verify($user, $data['code'])) {
            // mark session or sanctum token as 2FA-verified
            $request->session()->put('2fa_passed', true);
            $user->forceFill(['two_factor_confirmed_at' => now()])->save();

            return response()->json(['status' => 'verified']);
        }

        return response()->json(['message' => 'Invalid or expired code'], 422);
    }
}
