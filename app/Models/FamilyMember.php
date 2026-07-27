<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'cadet_id',
        'relationship', // Ej: Padre, Madre, Tutor
        'first_name',
        'last_name',
        'dni',
        'phone',
        'occupation',
        'is_emergency_contact',
    ];

    public function cadet(): BelongsTo
    {
        return $this->belongsTo(Cadet::class);
    }
}
