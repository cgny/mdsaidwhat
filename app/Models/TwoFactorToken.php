<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class TwoFactorToken extends Model
{
    protected $fillable = [
        'user_id','code_hash','expires_at','consumed_at','ip','ua'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'consumed_at'=> 'datetime',
    ];

    public function scopeActive(Builder $q): Builder
    {
        return $q->whereNull('consumed_at')->where('expires_at', '>', now());
    }

    public function user() { return $this->belongsTo(User::class); }
}
