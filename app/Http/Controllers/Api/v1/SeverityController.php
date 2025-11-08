<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Severity;

class SeverityController extends Controller
{
    public function index()
    {
        // Useful to populate dropdowns
        return response()->json(Severity::orderBy('level')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:120',
            'level' => 'required|integer|min:1|max:10',
            'color' => 'nullable|string|max:30', // optional hex/name
        ]);

        $severity = Severity::create($data);
        return response()->json($severity, 201);
    }

    public function show(Severity $severity)
    {
        return response()->json($severity);
    }

    public function update(Request $request, Severity $severity)
    {
        $data = $request->validate([
            'name'  => 'sometimes|string|max:120',
            'level' => 'sometimes|integer|min:1|max:10',
            'color' => 'sometimes|nullable|string|max:30',
        ]);

        $severity->update($data);
        return response()->json($severity->fresh());
    }

    public function destroy(Severity $severity)
    {
        $severity->delete();
        return response()->json(null, 204);
    }
}
