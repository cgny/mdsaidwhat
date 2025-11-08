<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Note extends Model
{
    protected $primaryKey = 'n_id';

    use Searchable;

    use /* Searchable if using Scout */;

    protected $fillable = [
        'patient_id','hospital_id','doctor_id','primary_diagnosis_id',
        'source','raw_text','status_id','meta','severity_id','encountered_at'
    ];

    protected $casts = [
        'raw_text'      => 'encrypted',
        'meta'          => 'array',
        'encountered_at'=> 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'p_id');
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'hospital_id', 'h_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', 'd_id');
    }

    public function primaryDiagnosis()
    {
        return $this->belongsTo(Diagnosis::class, 'primary_diagnosis_id', 'diag_id');
    }

    public function summary() { return $this->hasOne(NoteSummary::class, 'note_id','ns_id'); }
    public function severity() { return $this->hasOne(Severity::class, 's_id', 'severity_id'); }

    /* ---------- Filter Scopes ---------- */

    public function scopeFilter($q, array $f)
    {
        return $q
            ->when($f['hospital_id'] ?? null, fn($q,$v) => $q->where('hospital_id', $v))
            ->when($f['doctor_id'] ?? null, fn($q,$v) => $q->where('doctor_id', $v))
            ->when($f['diagnosis_id'] ?? null, fn($q,$v) => $q->where('primary_diagnosis_id', $v))
            ->when($f['severity_min'] ?? null, fn($q,$v) => $q->where('severity','>=',(int)$v))
            ->when($f['severity_max'] ?? null, fn($q,$v) => $q->where('severity','<=',(int)$v))
            ->when($f['date_from'] ?? null, fn($q,$v) => $q->whereDate('encountered_at','>=',$v))
            ->when($f['date_to'] ?? null, fn($q,$v) => $q->whereDate('encountered_at','<=',$v))
            // free-text diagnosis/hospital/doctor names (optional)
            ->when($f['diagnosis_name'] ?? null, function($q,$v) {
        $q->whereHas('primaryDiagnosis', fn($qq) => $qq->where('name','like',"%{$v}%"));
            })
        ->when($f['doctor_name'] ?? null, function($q,$v) {
            $q->whereHas('doctor', fn($qq) => $qq->where('full_name','like',"%{$v}%"));
            })
        ->when($f['hospital_name'] ?? null, function($q,$v) {
            $q->whereHas('hospital', fn($qq) => $qq->where('name','like',"%{$v}%"));
            });
    }

    public function scopeSort($q, ?string $sort, ?string $dir)
    {
        $dir = strtolower($dir ?? 'desc') === 'asc' ? 'asc' : 'desc';

        return match ($sort) {
               'severity'   => $q->orderBy('severity', $dir),
            'date'       => $q->orderBy('encountered_at', $dir),
            'doctor'     => $q->join('doctors','doctors.id','=','notes.doctor_id')
        ->orderBy('doctors.full_name',$dir)->select('notes.*'),
            'hospital'   => $q->join('hospitals','hospitals.id','=','notes.hospital_id')
        ->orderBy('hospitals.name',$dir)->select('notes.*'),
            'diagnosis'  => $q->join('diagnoses','diagnoses.id','=','notes.primary_diagnosis_id')
        ->orderBy('diagnoses.name',$dir)->select('notes.*'),
            default      => $q->orderBy('encountered_at','desc'),
        };
    }
}
