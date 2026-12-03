<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelPmi extends Model
{
    protected $table = 'pmi';

    protected $primaryKey = 'idpmi';

    protected $fillable = [
        'idpengadu',
        'idnegara',
        'idperusahaan',
        'nama',
        'nik',
        'jeniskelamin',
        'tanggallahir',
        'nohp',
        'alamat',
        'alamatkerja',
        'statuspmi',
    ];

    protected function casts(): array
    {
        return [
            'idpengadu' => 'integer',
            'idnegara' => 'integer',
            'idperusahaan' => 'integer',
            'tanggallahir' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE TABEL PENGADU
    |--------------------------------------------------------------------------
    */

    public function pengadu(): BelongsTo
    {
        return $this->belongsTo(
            ModelPengadu::class,
            'idpengadu',
            'idpengadu'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE TABEL NEGARA
    |--------------------------------------------------------------------------
    */

    public function negara(): BelongsTo
    {
        return $this->belongsTo(
            ModelNegara::class,
            'idnegara',
            'idnegara'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE TABEL PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(
            ModelPerusahaan::class,
            'idperusahaan',
            'idperusahaan'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE TABEL PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function pengaduan(): HasMany
    {
        return $this->hasMany(
            ModelPengaduan::class,
            'idpmi',
            'idpmi'
        );
    }
}
