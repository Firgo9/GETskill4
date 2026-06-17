<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokter';
    protected $primaryKey = 'id_dokter';
    protected $fillable = ['nama_dokter', 'telepon', 'id_spesialis'];

    public function spesialis()
    {
        return $this->belongsTo(Spesialis::class, 'id_spesialis');
    }
}
