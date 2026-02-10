<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';
    public $timestamps = true;

    protected $fillable = [
        'nama_kelas',
        'id_kompetensi',
    ];

    public function kompetensi(): BelongsTo
    {
        return $this->belongsTo(KompetensiKeahlian::class, 'id_kompetensi', 'id_kompetensi');
    }
}
