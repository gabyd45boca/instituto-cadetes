<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CadetEducation extends Model
{
    use HasFactory;

    // Le indicamos a Eloquent el nombre exacto de la tabla en la BD
    protected $table = 'cadet_educations';

    protected $fillable = [
        'cadet_id',
        'title',
        'institution',
        'completion_year',
        'level',
    ];

    public function cadet()
    {
        return $this->belongsTo(Cadet::class);
    }
}