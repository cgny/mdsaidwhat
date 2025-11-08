<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoteSummary extends Model
{
    protected $primaryKey = 'ns_id';
    protected $fillable = ['note_id','summary','glossary','model_metadata'];

    protected $casts = [
        'summary'        => 'encrypted',
        'glossary'       => 'encrypted:array',
        'model_metadata' => 'array',
    ];

    public function note() { return $this->belongsTo(Note::class); }
}
