<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 10/26/25
 * Time: 12:42 AM
 */

use Illuminate\Foundation\Http\FormRequest;

class NoteIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check(); // policies also apply in controller
    }

    public function rules(): array
    {
        return [
            'hospital_id'   => ['nullable','integer','exists:hospitals,id'],
            'doctor_id'     => ['nullable','integer','exists:doctors,id'],
            'diagnosis_id'  => ['nullable','integer','exists:diagnoses,id'],
            'diagnosis_name'=> ['nullable','string','max:100'],
            'hospital_name' => ['nullable','string','max:100'],
            'doctor_name'   => ['nullable','string','max:100'],
            'severity_min'  => ['nullable','integer','min:0','max:100'],
            'severity_max'  => ['nullable','integer','min:0','max:100'],
            'date_from'     => ['nullable','date'],
            'date_to'       => ['nullable','date'],
            'sort'          => ['nullable','in:date,severity,doctor,hospital,diagnosis'],
            'dir'           => ['nullable','in:asc,desc'],
            'per_page'      => ['nullable','integer','min:5','max:200'],
        ];
    }

    public function filters(): array
    {
        // optional helper if you use laravel-legitimize/filtering package; otherwise ignore
        return [];
    }
}