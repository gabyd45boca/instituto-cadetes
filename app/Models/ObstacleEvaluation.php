<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObstacleEvaluation extends Model
{
    use HasFactory;

    protected $table = 'obstacle_evaluations';

    protected $fillable = [
        'cadet_id',
        'date',
        'course_year',
        'commission',
        'obstacle_name',
        'technique',
        'time_record',
        'diagnosis',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function cadet()
    {
        return $this->belongsTo(Cadet::class);
    }
}