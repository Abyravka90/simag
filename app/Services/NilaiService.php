<?php

namespace App\Services;

use App\Models\Nilai;
use App\Models\Siswa;

class NilaiService
{
    public function hitungNilaiAkhir(int $siswaId, int $mapelId): ?float
    {
        $rataFormatif = Nilai::where('siswa_id', $siswaId)
            ->where('mapel_id', $mapelId)
            ->where('jenis', 'Formatif')
            ->avg('nilai');

        $rataSumatif = Nilai::where('siswa_id', $siswaId)
            ->where('mapel_id', $mapelId)
            ->where('jenis', 'Sumatif')
            ->avg('nilai');

        $pas = Nilai::where('siswa_id', $siswaId)
            ->where('mapel_id', $mapelId)
            ->where('jenis', 'PAS')
            ->value('nilai');

        if ($rataFormatif === null && $rataSumatif === null && $pas === null) {
            return null;
        }

        $rataFormatif = $rataFormatif ?: 0;
        $rataSumatif = $rataSumatif ?: 0;
        $pas = $pas ?: 0;

        return ($rataFormatif * 0.4) + ($rataSumatif * 0.4) + ($pas * 0.2);
    }

    public function getRekapKelas(int $kelasId, int $mapelId): array
    {
        $siswas = Siswa::where('kelas_id', $kelasId)->with('kelas')->get();

        $rekap = [];
        foreach ($siswas as $siswa) {
            $rataFormatif = Nilai::where('siswa_id', $siswa->id)
                ->where('mapel_id', $mapelId)
                ->where('jenis', 'Formatif')
                ->avg('nilai');

            $rataSumatif = Nilai::where('siswa_id', $siswa->id)
                ->where('mapel_id', $mapelId)
                ->where('jenis', 'Sumatif')
                ->avg('nilai');

            $pas = Nilai::where('siswa_id', $siswa->id)
                ->where('mapel_id', $mapelId)
                ->where('jenis', 'PAS')
                ->value('nilai');

            $nilaiAkhir = $this->hitungNilaiAkhir($siswa->id, $mapelId);

            $rekap[] = [
                'siswa' => $siswa,
                'rata_formatif' => $rataFormatif ? round($rataFormatif, 2) : 0,
                'rata_sumatif' => $rataSumatif ? round($rataSumatif, 2) : 0,
                'pas' => $pas ? round($pas, 2) : 0,
                'nilai_akhir' => $nilaiAkhir ? round($nilaiAkhir, 2) : 0,
            ];
        }

        return $rekap;
    }
}
