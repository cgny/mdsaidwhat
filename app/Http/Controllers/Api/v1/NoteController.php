<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $q = Note::with(['hospital','doctor','patient','severity']);

        if ($hid = $request->integer('h_id')) {
            $q->where('h_id', $hid);
        }
        if ($did = $request->integer('d_id')) {
            $q->where('d_id', $did);
        }
        if ($pid = $request->integer('patient_id')) {
            $q->where('patient_id', $pid);
        }
        if ($sid = $request->integer('severity_id')) {
            $q->where('severity_id', $sid);
        }
        if ($search = $request->string('search')->toString()) {
            $q->where(fn($qq) =>
                $qq->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%")
            );
        }

        return response()->json($q->latest()->paginate($request->integer('per_page', 15)));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'h_id'        => 'required|exists:hospitals,id',
            'd_id'        => 'required|exists:doctors,id',
            'patient_id'  => 'required|exists:patients,id',
            'severity_id' => 'nullable|exists:severities,id',
            'title'       => 'required|string|max:255',
            'body'        => 'required|string',
            'tags'        => 'nullable|array',
            'tags.*'      => 'string|max:50',
        ]);

        $note = Note::create($data);
        return response()->json($note->load(['hospital','doctor','patient','severity']), 201);
    }

    public function show(Note $note)
    {
        return response()->json($note->load(['hospital','doctor','patient','severity']));
    }

    public function update(Request $request, Note $note)
    {
        $data = $request->validate([
            'h_id'        => 'sometimes|exists:hospitals,id',
            'd_id'        => 'sometimes|exists:doctors,id',
            'patient_id'  => 'sometimes|exists:patients,id',
            'severity_id' => 'sometimes|nullable|exists:severities,id',
            'title'       => 'sometimes|string|max:255',
            'body'        => 'sometimes|string',
            'tags'        => 'sometimes|array|nullable',
            'tags.*'      => 'string|max:50',
        ]);

        $note->update($data);
        return response()->json($note->fresh()->load(['hospital','doctor','patient','severity']));
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return response()->json(null, 204);
    }
}
