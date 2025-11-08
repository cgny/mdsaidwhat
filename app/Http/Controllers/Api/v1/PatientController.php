<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $q = Patient::query();

        if ($hid = $request->integer('h_id')) {
            $q->where('h_id', $hid);
        }

        if ($search = $request->string('search')->toString()) {
            $q->where(fn($qq) =>
                $qq->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('mrn', 'like', "%{$search}%")
            );
        }

        return response()->json($q->latest()->paginate($request->integer('per_page', 15)));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'h_id'       => 'required|exists:hospitals,id',
            'first_name' => 'required|string|max:120',
            'last_name'  => 'required|string|max:120',
            'dob'        => 'nullable|date',
            'sex'        => 'nullable|in:M,F,O',
            'mrn'        => 'nullable|string|max:100|unique:patients,mrn',
            'email'      => 'nullable|email|max:255',
            'phone'      => 'nullable|string|max:50',
            'address'    => 'nullable|string|max:500',
        ]);

        $patient = Patient::create($data);
        return response()->json($patient, 201);
    }

    public function show(Patient $patient)
    {
        return response()->json($patient);
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'h_id'       => 'sometimes|exists:hospitals,id',
            'first_name' => 'sometimes|string|max:120',
            'last_name'  => 'sometimes|string|max:120',
            'dob'        => 'sometimes|date|nullable',
            'sex'        => 'sometimes|in:M,F,O|nullable',
            'mrn'        => 'sometimes|nullable|string|max:100|unique:patients,mrn,' . $patient->id,
            'email'      => 'sometimes|nullable|email|max:255',
            'phone'      => 'sometimes|nullable|string|max:50',
            'address'    => 'sometimes|nullable|string|max:500',
        ]);

        $patient->update($data);
        return response()->json($patient->fresh());
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return response()->json(null, 204);
    }
}
