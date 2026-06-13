<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('konfigurasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah')->nullable();
            $table->string('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email_sekolah')->nullable();
            $table->string('logo')->nullable();
            $table->string('app_name')->default('SiMAG');
            $table->string('app_tagline')->default('Sistem Manajemen Administrasi Guru');
            $table->text('login_quote')->nullable();
            $table->string('login_quote_author')->nullable();
            $table->integer('stats_modul')->default(6);
            $table->integer('stats_level')->default(4);
            $table->integer('stats_platform')->default(1);
            $table->integer('kkm_default')->default(75);
            $table->integer('bobot_formatif')->default(40);
            $table->integer('bobot_sumatif')->default(40);
            $table->integer('bobot_pas')->default(20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konfigurasis');
    }
};
