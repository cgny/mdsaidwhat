<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnosis extends Model
{
    protected $primaryKey = 'di_id';
    protected $fillable = ['code','name'];
    public function notes() { return $this->hasMany(Note::class, 'primary_diagnosis_id'); }
}
