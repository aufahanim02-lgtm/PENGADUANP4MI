<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModelPenugasan extends Model
{
    protected $table = 'penugasan';

    protected $primaryKey = 'idpenugasan';

    protected $fillable = [
        'idpengaduan',
        'iduser',
        'idpemberi',
        'catatan',
        'tanggalpenugasan',
    ];

    protected function casts(): array
    {
        return [
            'tanggalpenugasan' => 'datetime',
        ];
    }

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

    public function pemberi(): BelongsTo
    {
        return $this->belongsTo(
            ModelUser::class,
            'idpemberi',
            'iduser'
        );
    }
}
