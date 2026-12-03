<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelPengaduan extends Model
{
    protected $table = 'pengaduan';

    protected $primaryKey = 'idpengaduan';

    protected $fillable = [
        'nomor_tiket',
        'idpengadu',
        'idpmi',
        'idkategori',
        'idwilayah',
        'iduser',
        'judul',
        'isi',
        'tanggal',
        'tanggalkejadian',
        'lokasikejadian',
        'status',
        'catatanpenolakan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tanggalkejadian' => 'date',
        ];
    }

    // Relasi ke Pengadu
    public function pengadu(): BelongsTo
    {
        return $this->belongsTo(
            ModelPengadu::class,
            'idpengadu',
            'idpengadu'
        );
    }

    // Relasi ke PMI
    public function pmi(): BelongsTo
    {
        return $this->belongsTo(
            ModelPmi::class,
            'idpmi',
            'idpmi'
        );
    }

    // Relasi ke Kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            ModelKategori::class,
            'idkategori',
            'idkategori'
        );
    }

    // Relasi ke Wilayah
    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(
            ModelWilayah::class,
            'idwilayah',
            'idwilayah'
        );
    }

    // Relasi ke Petugas
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(
            ModelUser::class,
            'iduser',
            'iduser'
        );
    }

    // Relasi ke Bukti
    public function bukti(): HasMany
    {
        return $this->hasMany(
            ModelBukti::class,
            'idpengaduan',
            'idpengaduan'
        );
    }

    // Relasi ke Tindak Lanjut
    public function tindaklanjut(): HasMany
    {
        return $this->hasMany(
            ModelTindaklanjut::class,
            'idpengaduan',
            'idpengaduan'
        );
    }

    // Relasi ke Notifikasi
    public function notifikasi(): HasMany
    {
        return $this->hasMany(
            ModelNotifikasi::class,
            'idpengaduan',
            'idpengaduan'
        );
    }

    // Relasi ke Riwayat Status
    public function riwayatstatus(): HasMany
    {
        return $this->hasMany(
            ModelRiwayatstatus::class,
            'idpengaduan',
            'idpengaduan'
        );
    }

    // Relasi ke Penugasan
    public function penugasan(): HasMany
    {
        return $this->hasMany(
            ModelPenugasan::class,
            'idpengaduan',
            'idpengaduan'
        );
    }
}
