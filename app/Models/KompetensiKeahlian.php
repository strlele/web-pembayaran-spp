<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KompetensiKeahlian extends Model
{
    protected $table = 'kompetensi_keahlian';
    protected $primaryKey = 'id_kompetensi';
    public $timestamps = true;

    protected $fillable = [
        'kode_kompetensi',
        'nama_kompetensi',
    ];

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class, 'id_kompetensi', 'id_kompetensi');
    }
}
