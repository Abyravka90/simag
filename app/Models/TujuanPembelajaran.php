<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TujuanPembelajaran extends Model
{
    use HasFactory;

    protected $fillable = ['mapel_id', 'kode_tp', 'deskripsi_tp'];

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class);
    }
}
