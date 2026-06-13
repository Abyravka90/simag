<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konfigurasi;
use Illuminate\Http\Request;

class KonfigurasiController extends Controller
{
    public function index()
    {
        $konfig = Konfigurasi::first();

        if (! $konfig) {
            $konfig = Konfigurasi::create([
                'app_name' => 'SiMAG',
                'app_tagline' => 'Sistem Manajemen Administrasi Guru',
                'kkm_default' => 75,
                'bobot_formatif' => 40,
                'bobot_sumatif' => 40,
                'bobot_pas' => 20,
            ]);
        }

        return view('admin.konfigurasi.index', compact('konfig'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_sekolah' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'email_sekolah' => 'nullable|email|max:255',
            'app_name' => 'required|string|max:50',
            'app_tagline' => 'required|string|max:255',
            'login_quote' => 'nullable|string',
            'login_quote_author' => 'nullable|string|max:255',
            'kkm_default' => 'required|integer|min:0|max:100',
            'bobot_formatif' => 'required|integer|min:0|max:100',
            'bobot_sumatif' => 'required|integer|min:0|max:100',
            'bobot_pas' => 'required|integer|min:0|max:100',
        ]);

        $konfig = Konfigurasi::first();

        if (! $konfig) {
            $konfig = new Konfigurasi;
        }

        if ($request->hasFile('logo')) {
            $request->validate(['logo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048']);
            $filename = 'logo.'.$request->file('logo')->extension();
            $request->file('logo')->storeAs('public/konfigurasi', $filename);
            $validated['logo'] = 'storage/konfigurasi/'.$filename;
        }

        $konfig->fill($validated);
        $konfig->save();

        return redirect()->route('admin.konfigurasi')->with('success', 'Konfigurasi berhasil diperbarui.');
    }
}
