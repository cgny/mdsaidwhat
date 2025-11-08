<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\Relationship;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $primaryKey = 'h_id';
    protected $fillable = [
        'name',
        'address_1',
        'address_2',
        'city',
        'state',
        'country',
        'postal_code',
    ];
    public function notes(){ return $this->hasMany(Note::class, 'hospital_id', 'h_id'); }
    public function doctors(){ return $this->hasMany(Doctor::class, 'hospital_id','h_id'); }
}
