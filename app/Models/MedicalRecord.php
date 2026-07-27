<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $table = 'medical_records';

    protected $fillable = [
        'cadet_id',
        'record_type',
        'date',
        'course_year',
        'diagnosis',
        'treatment',
        'days_off',
        'referred_to',
        'appointment_datetime',
        'has_certificate',
        'medic_name',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'date'                 => 'date',
            'appointment_datetime' => 'datetime',
            'has_certificate'      => 'boolean',
        ];
    }

    public function cadet()
    {
        return $this->belongsTo(Cadet::class);
    }
}