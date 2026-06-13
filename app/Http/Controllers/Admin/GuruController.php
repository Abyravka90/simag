<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\GuruImport;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = User::role('Guru')
            ->with('mapelDiampu:id,nama_mapel', 'mapelDiampu.kelasDiampu')
            ->orderBy('name')
            ->paginate(10);

        $allMapels = Mapel::all();
        $allKelas = Kelas::all();

        return view('admin.guru.index', compact('gurus', 'allMapels', 'allKelas'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nik' => 'required|string|size:16|unique:users,nik',
            'nip' => 'nullable|string|max:30|unique:users,nip',
            'nuptk' => 'nullable|string|max:30|unique:users,nuptk',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'mapel_list' => 'nullable|array',
            'mapel_list.*.mapel_id' => 'required_with:mapel_list|exists:mapels,id',
            'mapel_list.*.kelas_id' => 'required_with:mapel_list|exists:kelas,id',
        ];

        $validated = $request->validate($rules);

        $validated['password'] = Hash::make($validated['password']);

        if ($request->hasFile('foto_profil')) {
            $validated['foto_profil'] = $request->file('foto_profil')->store('fotos/profil', 'public');
        }

        $user = User::create($validated);
        $user->assignRole('Guru');

        if ($request->filled('mapel_list')) {
            $pivotData = [];
            foreach ($request->mapel_list as $item) {
                $pivotData[$item['mapel_id']] = ['kelas_id' => $item['kelas_id']];
            }
            $user->mapelDiampu()->sync($pivotData);
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Data guru berhasil disimpan.']);
        }

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil disimpan.');
    }

    public function show($id)
    {
        $user = User::with('mapelDiampu:id,nama_mapel')->findOrFail($id);

        $mapelList = $user->mapelDiampu->map(function ($m) {
            return [
                'mapel_id' => $m->id,
                'mapel_nama' => $m->nama_mapel,
                'kelas_id' => $m->pivot->kelas_id,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $user,
            'mapel_list' => $mapelList,
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:6',
            'nik' => 'required|string|size:16|unique:users,nik,'.$user->id,
            'nip' => 'nullable|string|max:30|unique:users,nip,'.$user->id,
            'nuptk' => 'nullable|string|max:30|unique:users,nuptk,'.$user->id,
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'mapel_list' => 'nullable|array',
            'mapel_list.*.mapel_id' => 'required_with:mapel_list|exists:mapels,id',
            'mapel_list.*.kelas_id' => 'required_with:mapel_list|exists:kelas,id',
        ];

        $validated = $request->validate($rules);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $validated['foto_profil'] = $request->file('foto_profil')->store('fotos/profil', 'public');
        }

        $user->update($validated);

        if ($request->has('mapel_list')) {
            $pivotData = [];
            foreach ($request->mapel_list as $item) {
                $pivotData[$item['mapel_id']] = ['kelas_id' => $item['kelas_id']];
            }
            $user->mapelDiampu()->sync($pivotData);
        } else {
            $user->mapelDiampu()->sync([]);
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Data guru berhasil diperbarui.']);
        }

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $user->mapelDiampu()->sync([]);
        $user->removeRole('Guru');
        $user->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Data guru berhasil dihapus.']);
        }

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus.');
    }

    public function import()
    {
        return view('admin.guru.import');
    }

    public function importStore(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,xls']);

        $import = new GuruImport;

        try {
            Excel::import($import, $request->file('file'));

            $count = $import->getRowCount();
            $errors = $import->getErrors();

            if ($count > 0) {
                $msg = "$count data guru berhasil diimport. Password default: password";
                if (! empty($errors)) {
                    $msg .= '. ' . implode('. ', array_slice($errors, 0, 5))
                        . (count($errors) > 5 ? ' (dan ' . (count($errors) - 5) . ' error lainnya)' : '');
                }

                return redirect()->route('admin.guru.index')->with('success', $msg);
            }

            $errorMsg = ! empty($errors) ? implode('. ', $errors) : 'Tidak ada data yang diimport. Periksa format file.';

            return back()->with('error', $errorMsg);
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $msgs = [];
            foreach ($failures as $i => $failure) {
                if ($i >= 5) {
                    $msgs[] = 'dan ' . (count($failures) - 5) . ' error lainnya';

                    break;
                }
                $msgs[] = 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }

            return back()->with('error', 'Gagal import: ' . implode('. ', $msgs));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    public function templateImport()
    {
        $headers = ['nama', 'email', 'nik', 'nip', 'nuptk', 'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'telepon'];
        $sample = [['Contoh Guru', 'guru@sekolah.sch.id', '1234567890123456', '198765432109876', '1234567890123456', 'Jakarta', '1990-01-15', 'Islam', 'Jl. Contoh No. 1', '08123456789']];

        return Excel::download(new class($headers, $sample) implements FromArray, WithHeadings
        {
            private $h;

            private $d;

            public function __construct($h, $d)
            {
                $this->h = $h;
                $this->d = $d;
            }

            public function headings(): array
            {
                return $this->h;
            }

            public function array(): array
            {
                return $this->d;
            }
        }, 'template-import-guru.xlsx');
    }
}
