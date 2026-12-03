<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelNegara extends Model
{
    protected $table = 'negara';

    protected $primaryKey = 'idnegara';

    protected $fillable = [
        'namnegara',
        'kodeiso2',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function perusahaan(): HasMany
    {
        return $this->hasMany(
            ModelPerusahaan::class,
            'idnegara',
            'idnegara'
        );
    }

    public function pmi(): HasMany
    {
        return $this->hasMany(
            ModelPmi::class,
            'idnegara',
            'idnegara'
        );
    }
}
