<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konfigurasi extends Model
{
    protected $fillable = [
        'nama_sekolah', 'alamat', 'telepon', 'email_sekolah', 'logo',
        'app_name', 'app_tagline', 'login_quote', 'login_quote_author',
        'stats_modul', 'stats_level', 'stats_platform',
        'kkm_default', 'bobot_formatif', 'bobot_sumatif', 'bobot_pas',
    ];
}
