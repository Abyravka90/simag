<?php

namespace App\Services;

use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Collection;

class ProgramBantuanService
{
    public function getSiswaRemedialOtomatis(int $mapelId, int $kelasId, int $tpId): Collection
    {
        $siswaIds = Nilai::selectRaw('siswa_id, AVG(nilai) as avg_nilai')
            ->where('mapel_id', $mapelId)
            ->where('tp_id', $tpId)
            ->where('jenis', 'Formatif')
            ->whereHas('siswa', function ($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            })
            ->groupBy('siswa_id')
            ->havingRaw('AVG(nilai) < 75')
            ->pluck('siswa_id');

        return Siswa::whereIn('id', $siswaIds)
            ->where('kelas_id', $kelasId)
            ->orderBy('nama')
            ->get();
    }

    public function getNilaiAwal(int $siswaId, int $mapelId, int $tpId): ?float
    {
        $avg = Nilai::where('siswa_id', $siswaId)
            ->where('mapel_id', $mapelId)
            ->where('tp_id', $tpId)
            ->where('jenis', 'Formatif')
            ->avg('nilai');

        return $avg ? round($avg, 2) : null;
    }
}
