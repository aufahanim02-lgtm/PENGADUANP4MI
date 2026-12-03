<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelWilayah extends Model
{
    protected $table = 'wilayah';

    protected $primaryKey = 'idwilayah';

    protected $fillable = [
        'provinsi',
        'kabupaten',
        'kecamatan',
    ];

    public function pengadu(): HasMany
    {
        return $this->hasMany(
            ModelPengadu::class,
            'idwilayah',
            'idwilayah'
        );
    }

    public function pengaduan(): HasMany
    {
        return $this->hasMany(
            ModelPengaduan::class,
            'idwilayah',
            'idwilayah'
        );
    }
}
