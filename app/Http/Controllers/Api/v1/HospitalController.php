<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function index(Request $request)
    {
        $q = Hospital::query();

        if ($search = $request->string('search')->toString()) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('city', 'like', "%{$search}%");
        }

        return response()->json($q->latest()->paginate($request->integer('per_page', 15)));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'nullable|string|max:50',
            'email'  => 'nullable|email|max:255',
            'address'=> 'nullable|string|max:500',
            'city'   => 'nullable|string|max:120',
            'state'  => 'nullable|string|max:120',
            'zip'    => 'nullable|string|max:30',
        ]);

        $hospital = Hospital::create($data);
        return response()->json($hospital, 201);
    }

    public function show(Hospital $hospital)
    {
        return response()->json($hospital);
    }

    public function update(Request $request, Hospital $hospital)
    {
        $data = $request->validate([
            'name'   => 'sometimes|required|string|max:255',
            'phone'  => 'sometimes|nullable|string|max:50',
            'email'  => 'sometimes|nullable|email|max:255',
            'address'=> 'sometimes|nullable|string|max:500',
            'city'   => 'sometimes|nullable|string|max:120',
            'state'  => 'sometimes|nullable|string|max:120',
            'zip'    => 'sometimes|nullable|string|max:30',
        ]);

        $hospital->update($data);
        return response()->json($hospital);
    }

    public function destroy(Hospital $hospital)
    {
        $hospital->delete();
        return response()->json(null, 204);
    }
}