<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Specialties as Specialty;

class SpecialtyController extends Controller
{
    public function index(Request $request)
    {
        $q = Specialty::query();

        if ($search = $request->string('search')->toString()) {
            $q->where('name', 'like', "%{$search}%");
        }

        return response()->json($q->orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120|unique:specialties,name',
        ]);

        return response()->json(Specialty::create($data), 201);
    }

    public function show(Specialty $specialty)
    {
        return response()->json($specialty);
    }

    public function update(Request $request, Specialty $specialty)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120|unique:specialties,name,' . $specialty->id,
        ]);

        $specialty->update($data);
        return response()->json($specialty->fresh());
    }

    public function destroy(Specialty $specialty)
    {
        $specialty->delete();
        return response()->json(null, 204);
    }
}
