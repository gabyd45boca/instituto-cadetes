<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CadetAddress extends Model
{
    use HasFactory;

    protected $table = 'cadet_addresses';

    protected $fillable = [
        'cadet_id',
        'address_type',
        'street',
        'number',
        'floor',
        'apartment',
        'neighborhood',
        'locality',
        'department',
        'postal_code',
        'latitude',
        'longitude',
        'landlord_name',
        'landlord_phone',
    ];

    public function cadet()
    {
        return $this->belongsTo(Cadet::class);
    }
}