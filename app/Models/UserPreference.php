<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    protected $fillable = [
        'user_id',
        'theme',        // light | dark | system
        'locale',       // en, es, etc.
        'timezone',     // America/New_York
        'date_format',  // Y-m-d, m/d/Y, etc.
        'notify_email',
        'notify_push',
        'extras',       // arbitrary JSON (feature flags, UI toggles)
    ];

    protected $casts = [
        'notify_email' => 'boolean',
        'notify_push'  => 'boolean',
        'extras'       => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
