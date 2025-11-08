<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Note;
use App\Models\NoteSummary;

class SummarizeNoteJob implements ShouldQueue
{

    /**
     * Create a new job instance.
     */
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $noteId, public int $requestedBy)
    {

    }

    public function handle(\App\Services\Contracts\NoteSummarizer $summarizer)
    {
        $note = Note::with('summary')->findOrFail($this->noteId);

        [$summary, $glossary, $metadata] = $summarizer->summarize($note->raw_text);

        NoteSummary::updateOrCreate(
            ['note_id' => $note->id],
            ['summary' => $summary, 'glossary' => $glossary, 'model_metadata' => $metadata]
        );

        $note->update(['status' => 'ready']);

        activity()->causedBy($this->requestedBy)
            ->performedOn($note)
            ->withProperties(['job' => self::class, 'model' => $metadata['model'] ?? null])
            ->log('Note summarized');
    }
}
