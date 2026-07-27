<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cadet extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    /**
     * Atributos habilitados para asignación masiva (Mass Assignment)
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'photo_path',
        'dni',
        'birth_date',
        'birth_place',
        'blood_type',
        'marital_status',
        'current_course_year',
        'status',
        'weight',
        'height',
        'physical_activity',
        'phone_cellular',
        'phone_landline',
        'email',
        'illnesses_spec',
        'allergies_spec',
        'brothers_count',
    ];

    /**
     * Cifrado automático y casteo de tipos para protección de datos confidenciales
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'weight' => 'decimal:2',
            'height' => 'decimal:2',
            'phone_cellular' => 'encrypted',
            'phone_landline' => 'encrypted',
            'email' => 'encrypted',
            'illnesses_spec' => 'encrypted',
            'allergies_spec' => 'encrypted',
        ];
    }

    // -----------------------------------------------------------------
    // Relaciones de Eloquent
    // -----------------------------------------------------------------

    public function addresses(): HasMany
    {
        return $this->hasMany(CadetAddress::class);
    }

    public function address(): HasOne
    {
        return $this->hasOne(CadetAddress::class)->latestOfMany();
    }

    public function educations(): HasMany
    {
        return $this->hasMany(CadetEducation::class);
    }

    public function familyMembers(): HasMany
    {
        return $this->hasMany(FamilyMember::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function tacticalInstructions(): HasMany
    {
        return $this->hasMany(TacticalInstruction::class);
    }

    public function obstacleEvaluations(): HasMany
    {
        return $this->hasMany(ObstacleEvaluation::class);
    }

    public function sanctions(): HasMany
    {
        return $this->hasMany(DisciplinarySanction::class);
    }
}
