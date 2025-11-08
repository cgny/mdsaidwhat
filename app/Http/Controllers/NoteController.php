<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Authenticatable;
use Illuminate\Http\Request;
use App\Models\Note;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class NoteController extends Controller
{

    use Authenticatable;

    public function index(\App\Http\Requests\NoteIndexRequest $request)
    {
        $this->authorize('viewAny', Note::class);

        $filters = $request->validated();

        $notes = Note::query()
            ->with(['patient','summary','hospital','doctor','primaryDiagnosis'])
            ->filter($filters)
            ->sort($filters['sort'] ?? null, $filters['dir'] ?? null)
            ->paginate($filters['per_page'] ?? 20)
            ->appends($filters); // preserve query string for pagination links

        return inertia('Notes/Index', [
            'notes'   => $notes,
            'filters' => $filters,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => ['required','exists:patients,id'],
            'raw_text'   => ['required','string'],
            'source'     => ['nullable','string'],
        ]);

        $note = Note::create([
            'patient_id' => $data['patient_id'],
            'raw_text'   => $data['raw_text'],
            'source'     => $data['source'] ?? 'upload',
            'status'     => 'pending',
        ]);

        return redirect()->route('notes.show', $note);
    }

    public function show(Note $note)
    {
        $this->authorize('view', $note);
        return inertia('Notes/Show', ['note' => $note->load('patient','summary')]);
    }

    // Simple API ingest for mobile
    public function ingestApi(Request $request)
    {
        $this->authorize('create', Note::class);
        // similar validation as store()
        // return JSON with note id
    }
}
