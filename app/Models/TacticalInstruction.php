<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TacticalInstruction extends Model
{
    use HasFactory;

    protected $table = 'tactical_instructions';

    protected $fillable = [
        'cadet_id',
        'course_year',        // <--- Nuevo campo agregado
        'instruction_type',
        'date',
        'commission',
        'weapon_type',
        'cartridges_count',
        'shooting_position',
        'safety_measures_ok',
        'draw_technique',
        'clearing_technique',
        'magazine_change',
        'double_tap',
        'night_shoot',
        'displacement',
        'shots_fired_detail',
        'polygon_location',
        'equipment_detail',
        'legal_framework_ok',
        'instructor_name',
    ];

    protected function casts(): array
    {
        return [
            'date'               => 'date',
            'safety_measures_ok' => 'boolean',
            'magazine_change'    => 'boolean',
            'double_tap'         => 'boolean',
            'night_shoot'        => 'boolean',
            'displacement'       => 'boolean',
            'legal_framework_ok' => 'boolean',
        ];
    }

    public function cadet()
    {
        return $this->belongsTo(Cadet::class);
    }
}