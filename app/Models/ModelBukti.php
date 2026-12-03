<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModelBukti extends Model
{
    protected $table = 'bukti';

    protected $primaryKey = 'idbukti';

    protected $fillable = [
        'idpengaduan',
        'iduser',
        'namafile',
        'pathfile',
        'jenisfile',
        'ukuranfile',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'idpengaduan' => 'integer',
            'iduser' => 'integer',
            'ukuranfile' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(
            ModelPengaduan::class,
            'idpengaduan',
            'idpengaduan'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE PETUGAS
    |--------------------------------------------------------------------------
    */

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(
            ModelUser::class,
            'iduser',
            'iduser'
        );
    }
}
