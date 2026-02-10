<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrestasiDiskon extends Model
{
    protected $table = 'prestasi_diskon';

    protected $fillable = [
        'nisn',
        'bulan',
        'tahun',
        'peringkat',
        'diskon_persen',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'nisn', 'nisn');
    }
}
