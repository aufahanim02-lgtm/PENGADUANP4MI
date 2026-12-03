<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelPerusahaan extends Model
{
    protected $table = 'perusahaan';

    protected $primaryKey = 'idperusahaan';

    protected $fillable = [
        'idnegara',
        'namaperusahaan',
        'alamat',
        'nohp',
        'email',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function negara(): BelongsTo
    {
        return $this->belongsTo(
            ModelNegara::class,
            'idnegara',
            'idnegara'
        );
    }

    public function pmi(): HasMany
    {
        return $this->hasMany(
            ModelPmi::class,
            'idperusahaan',
            'idperusahaan'
        );
    }
}
