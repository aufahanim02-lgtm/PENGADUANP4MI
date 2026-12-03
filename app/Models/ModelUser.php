<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelUser extends Authenticatable
{
    protected $table = 'user';

    protected $primaryKey = 'iduser';

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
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

    // Pengaduan yang ditangani petugas
    public function pengaduanDitangani(): HasMany
    {
        return $this->hasMany(
            ModelPengaduan::class,
            'iduser',
            'iduser'
        );
    }

    // Tindak lanjut yang dibuat petugas
    public function tindaklanjut(): HasMany
    {
        return $this->hasMany(
            ModelTindaklanjut::class,
            'iduser',
            'iduser'
        );
    }

    // Penugasan yang diterima petugas
    public function penugasan(): HasMany
    {
        return $this->hasMany(
            ModelPenugasan::class,
            'iduser',
            'iduser'
        );
    }

    // Penugasan yang diberikan oleh admin
    public function penugasanDibuat(): HasMany
    {
        return $this->hasMany(
            ModelPenugasan::class,
            'idpemberi',
            'iduser'
        );
    }

    // Riwayat perubahan status oleh petugas
    public function riwayatstatus(): HasMany
    {
        return $this->hasMany(
            ModelRiwayatstatus::class,
            'iduser',
            'iduser'
        );
    }

    // Aktivitas admin dan petugas
    public function logaktivitas(): HasMany
    {
        return $this->hasMany(
            ModelLogaktivitas::class,
            'iduser',
            'iduser'
        );
    }
}
