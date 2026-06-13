<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProgramBantuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jenis',
        'mapel_id',
        'kelas_id',
        'tp_id',
        'bentuk_kegiatan',
        'waktu_pelaksanaan',
        'status',
        'catatan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function tp(): BelongsTo
    {
        return $this->belongsTo(TujuanPembelajaran::class);
    }

    public function siswas(): BelongsToMany
    {
        return $this->belongsToMany(Siswa::class, 'program_bantuan_siswa')
            ->withPivot('nilai_awal', 'nilai_akhir')
            ->withTimestamps();
    }
}
