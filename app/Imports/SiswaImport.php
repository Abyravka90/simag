<?php

namespace App\Imports;

use App\Models\Kelas;
use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class SiswaImport implements SkipsEmptyRows, ToModel, WithHeadingRow, WithValidation
{
    private int $rowCount = 0;

    private array $errors = [];

    public function model(array $row)
    {
        $kelas = Kelas::where('id', $row['kelas_id'])
            ->orWhere('nama_kelas', $row['kelas_id'])
            ->first();

        if (! $kelas) {
            $this->errors[] = 'Baris '.($this->rowCount + 2).': Kelas "'.$row['kelas_id'].'" tidak ditemukan';

            return null;
        }

        $exists = Siswa::where('nisn', $row['nisn'])->exists();
        if ($exists) {
            $this->errors[] = 'Baris '.($this->rowCount + 2).': NISN "'.$row['nisn'].'" sudah terdaftar';

            return null;
        }

        $this->rowCount++;

        return new Siswa([
            'nisn' => $row['nisn'],
            'nama' => $row['nama'],
            'gender' => strtoupper($row['gender']),
            'kelas_id' => $kelas->id,
        ]);
    }

    public function getRowCount(): int
    {
        return $this->rowCount;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function rules(): array
    {
        return [
            'nisn' => 'required',
            'nama' => 'required',
            'gender' => 'required|in:L,P,l,p',
            'kelas_id' => 'required',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'gender.in' => 'Gender harus L (Laki-laki) atau P (Perempuan)',
        ];
    }
}
