<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelPengadu extends Authenticatable
{
    protected $table = 'pengadu';

    protected $primaryKey = 'idpengadu';

    protected $fillable = [
        'nama',
        'nik',
        'nohp',
        'alamat',
        'idwilayah',
        'username',
        'password',
        'aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(
            ModelWilayah::class,
            'idwilayah',
            'idwilayah'
        );
    }

    public function pmi(): HasMany
    {
        return $this->hasMany(
            ModelPmi::class,
            'idpengadu',
            'idpengadu'
        );
    }

    public function pengaduan(): HasMany
    {
        return $this->hasMany(
            ModelPengaduan::class,
            'idpengadu',
            'idpengadu'
        );
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(
            ModelNotifikasi::class,
            'idpengadu',
            'idpengadu'
        );
    }
}
