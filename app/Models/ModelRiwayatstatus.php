<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModelRiwayatstatus extends Model
{
    protected $table = 'riwayatstatus';

    protected $primaryKey = 'idriwayatstatus';

    protected $fillable = [
        'idpengaduan',
        'iduser',
        'statuslama',
        'statusbaru',
        'keterangan',
    ];

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(
            ModelPengaduan::class,
            'idpengaduan',
            'idpengaduan'
        );
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(
            ModelUser::class,
            'iduser',
            'iduser'
        );
    }
}
