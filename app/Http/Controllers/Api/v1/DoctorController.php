<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $q = Doctor::with('hospital');

        if ($hid = $request->integer('h_id')) {
            $q->where('h_id', $hid);
        }

        if ($specialty = $request->string('specialty')->toString()) {
            $q->whereJsonContains('specialties', $specialty);
        }

        if ($search = $request->string('search')->toString()) {
            $q->where(fn($qq) =>
                $qq->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
            );
        }

        return response()->json($q->latest()->paginate($request->integer('per_page', 15)));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'h_id'        => 'required|exists:hospitals,id',
            'first_name'  => 'required|string|max:120',
            'last_name'   => 'required|string|max:120',
            'email'       => 'nullable|email|max:255|unique:doctors,email',
            'phone'       => 'nullable|string|max:50',
            // specialties stored as JSON array (e.g., ["Cardiology","Internal Medicine"])
            'specialties' => 'nullable|array',
            'specialties.*' => 'string|max:120',
        ]);

        $doctor = Doctor::create($data);
        return response()->json($doctor->load('hospital'), 201);
    }

    public function show(Doctor $doctor)
    {
        return response()->json($doctor->load('hospital'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'h_id'         => 'sometimes|exists:hospitals,id',
            'first_name'   => 'sometimes|string|max:120',
            'last_name'    => 'sometimes|string|max:120',
            'email'        => 'sometimes|nullable|email|max:255|unique:doctors,email,' . $doctor->id,
            'phone'        => 'sometimes|nullable|string|max:50',
            'specialties'  => 'sometimes|array',
            'specialties.*'=> 'string|max:120',
        ]);

        $doctor->update($data);
        return response()->json($doctor->fresh()->load('hospital'));
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return response()->json(null, 204);
    }
}
