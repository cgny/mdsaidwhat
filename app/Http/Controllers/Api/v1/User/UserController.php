<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->loadMissing([
            // include if your app wires these relations (optional)
            'doctor.hospital', 'hospital'
        ]);

        return response()->json($user);
    }
}
