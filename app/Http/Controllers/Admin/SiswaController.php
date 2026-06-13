<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\SiswaImport;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('kelas')->paginate(10);
        $kelasList = Kelas::all();

        return view('admin.siswa.index', compact('siswa', 'kelasList'));
    }

    public function create()
    {
        $kelasList = Kelas::all();

        return view('admin.siswa.create', compact('kelasList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn' => 'required|string|max:20|unique:siswas,nisn',
            'nama' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'kelas_id' => 'required|exists:kelas,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('fotos/siswa', 'public');
        }

        Siswa::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Siswa berhasil ditambahkan.']);
        }

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function show($id)
    {
        $siswa = Siswa::with('kelas')->findOrFail($id);

        if (request()->wantsJson()) {
            return response()->json($siswa);
        }

        return view('admin.siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $kelasList = Kelas::all();

        return view('admin.siswa.edit', compact('siswa', 'kelasList'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'nisn' => 'required|string|max:20|unique:siswas,nisn,'.$siswa->id,
            'nama' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'kelas_id' => 'required|exists:kelas,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $validated['foto'] = $request->file('foto')->store('fotos/siswa', 'public');
        }

        $siswa->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Siswa berhasil diperbarui.']);
        }

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);

        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }

        $siswa->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Siswa berhasil dihapus.']);
        }

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }

    public function import()
    {
        $kelasList = Kelas::all();

        return view('admin.siswa.import', compact('kelasList'));
    }

    public function importStore(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,xls']);

        $import = new SiswaImport;

        try {
            Excel::import($import, $request->file('file'));

            $count = $import->getRowCount();
            $errors = $import->getErrors();

            if ($count > 0) {
                $msg = "$count data siswa berhasil diimport.";
                if (! empty($errors)) {
                    $msg .= ' '.implode('. ', array_slice($errors, 0, 5)).(count($errors) > 5 ? ' (dan '.(count($errors) - 5).' error lainnya)' : '');
                }

                return redirect()->route('admin.siswa.index')->with('success', $msg);
            }

            $errorMsg = ! empty($errors) ? implode('. ', $errors) : 'Tidak ada data yang diimport. Periksa format file.';

            return back()->with('error', $errorMsg);
        } catch (ValidationException $e) {
            $failures = $e->failures();
            $msgs = [];
            foreach ($failures as $i => $failure) {
                if ($i >= 5) {
                    $msgs[] = 'dan '.(count($failures) - 5).' error lainnya';

                    break;
                }
                $msgs[] = 'Baris '.$failure->row().': '.implode(', ', $failure->errors());
            }

            return back()->with('error', 'Gagal import: '.implode('. ', $msgs));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: '.$e->getMessage());
        }
    }

    public function templateImport()
    {
        $headers = ['nisn', 'nama', 'gender', 'kelas_id'];
        $sampleData = [
            ['1234567890', 'Contoh Siswa', 'L', '1'],
        ];

        return Excel::download(new class($headers, $sampleData) implements FromArray, WithHeadings
        {
            private $headers;

            private $data;

            public function __construct($headers, $data)
            {
                $this->headers = $headers;
                $this->data = $data;
            }

            public function headings(): array
            {
                return $this->headers;
            }

            public function array(): array
            {
                return $this->data;
            }
        }, 'template-import-siswa.xlsx');
    }
}
