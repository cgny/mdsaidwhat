<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'   => 'sometimes|required|string|max:255',
            'phone'  => 'sometimes|nullable|string|max:50',
            'title'  => 'sometimes|nullable|string|max:120', // e.g., Physician, RN (optional)
        ]);

        $user->fill($data)->save();

        return response()->json($user->fresh());
    }
}
