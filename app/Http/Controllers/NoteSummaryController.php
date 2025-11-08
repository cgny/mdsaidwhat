<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\SummarizeNoteJob;

class NoteSummaryController extends Controller
{
    public function summarize(Note $note)
    {
        $this->authorize('update', $note);
        dispatch(new SummarizeNoteJob($note->n_id, auth()->id()));
        return back()->with('status', 'Summarization started');
    }
}
