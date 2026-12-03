<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModelLogaktivitas extends Model
{
    protected $table = 'logaktivitas';

    protected $primaryKey = 'idlogaktivitas';

    protected $fillable = [
        'iduser',
        'aktivitas',
        'modul',
        'deskripsi',
        'ip',
        'user_agent',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            ModelUser::class,
            'iduser',
            'iduser'
        );
    }
}
