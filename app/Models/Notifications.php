<?php

namespace App\Models;

use Illuminate\Notifications\DatabaseNotification;

class Notifications extends DatabaseNotification
{
    // Optional scopes/helpers
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }
}
