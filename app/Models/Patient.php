<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $primaryKey = 'p_id';

    protected $fillable = ['user_id','mrn','first_name','last_name','dob','email','contacts'];

    protected $casts = [
        'first_name' => 'encrypted',
        'last_name'  => 'encrypted',
        'dob'        => 'encrypted:date',
        'email'      => 'encrypted',
        'contacts'   => 'encrypted:array',
    ];

    public function notes() { return $this->hasMany(Note::class, 'patient_id','p_id'); }
    //public function hospital() { return $this->belongsTo(Hospital::class, 'h_id'); }
}
