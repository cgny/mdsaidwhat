<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function destroyOthers(Request $request)
    {
        $data = $request->validate([
            'password' => ['required','current_password'],
        ]);

        $request->user()->logoutOtherDevices($data['password']); // session guard
        return response()->json(['status' => 'others-logged-out']);
    }
}
