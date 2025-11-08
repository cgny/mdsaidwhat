<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DoctorProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();
        $doctor = $user->doctor; // ensure relation exists on User

        abort_if(!$doctor, 404, 'Doctor profile not found');

        $data = $request->validate([
            'first_name'   => 'sometimes|string|max:120',
            'last_name'    => 'sometimes|string|max:120',
            'phone_1'        => 'sometimes|nullable|string|max:50',
            'phone_2'        => 'sometimes|nullable|string|max:50',
            'phone_3'        => 'sometimes|nullable|string|max:50',
            'fax_1'        => 'sometimes|nullable|string|max:50',
            'bio'          => 'sometimes|nullable|string',
            'specialties'  => 'sometimes|array',
            'specialties.*'=> 'string|max:120',
        ]);

        $doctor->update($data);

        return response()->json($doctor->fresh('hospital'));
    }
}
