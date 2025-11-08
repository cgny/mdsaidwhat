<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $primaryKey = 'd_id';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'first_name',
        'last_name',
        'npi',
        'phone_1',
        'phone_2',
        'phone_3',
        'fax_1',
        'bio',
        'specialty_id',
        'hospital_id',
    ];

    protected $casts = [
        'specialties' => 'array', // now you can save multiple specialties
    ];

    public function notes() {
        return $this->hasMany(Note::class, 'doctor_id', 'd_id');
    }

    public function hospital() {
        return $this->belongsTo(Hospital::class, 'hospital_id', 'h_id');
    }

    public function specialtyList() {
        return $this->belongsToMany(Specialties::class, 'doctor_specialty', 'doctor_id', 'specialty_id');
    }
}
