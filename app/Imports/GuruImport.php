<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class GuruImport implements SkipsEmptyRows, ToModel, WithHeadingRow, WithValidation
{
    private int $rowCount = 0;

    private array $errors = [];

    private string $defaultPassword;

    public function __construct()
    {
        $this->defaultPassword = Hash::make('password');
    }

    public function model(array $row)
    {
        $exists = User::where('email', $row['email'])->orWhere('nik', $row['nik'])->exists();
        if ($exists) {
            $this->errors[] = 'Baris '.($this->rowCount + 2).': Email atau NIK sudah terdaftar';

            return null;
        }

        $this->rowCount++;

        $user = User::create([
            'name' => $row['nama'],
            'email' => $row['email'],
            'password' => $this->defaultPassword,
            'nik' => $row['nik'],
            'nip' => $row['nip'] ?? null,
            'nuptk' => $row['nuptk'] ?? null,
            'tempat_lahir' => $row['tempat_lahir'] ?? null,
            'tanggal_lahir' => ! empty($row['tanggal_lahir']) ? $row['tanggal_lahir'] : null,
            'agama' => $row['agama'] ?? null,
            'alamat' => $row['alamat'] ?? null,
            'telepon' => $row['telepon'] ?? null,
        ]);

        $user->assignRole('Guru');

        return $user;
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
            'nama' => 'required',
            'email' => 'required|email',
            'nik' => 'required|size:16',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nik.size' => 'NIK harus 16 karakter',
            'email.email' => 'Format email tidak valid',
        ];
    }
}
