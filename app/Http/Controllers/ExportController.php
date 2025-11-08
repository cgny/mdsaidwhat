<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\PDF;
use App\Models\Note;

class ExportController extends Controller
{
    public function pdf(Note $note)
    {
        $this->authorize('view', $note);
        $note->load('summary','patient');

        $pdf = PDF::loadView('pdf.note-summary', ['note' => $note]);
        return $pdf->download("note-{$note->n_id}.pdf");
    }
}
