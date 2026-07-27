<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisciplinarySanction extends Model
{
    use HasFactory;

    protected $table = 'disciplinary_sanctions';

    protected $fillable = [
        'cadet_id',
        'course_year',
        'date',
        'article',
        'infraction',
        'sanction',
        'description',
        'tribunal',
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