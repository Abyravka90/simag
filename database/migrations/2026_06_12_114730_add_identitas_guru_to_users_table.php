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
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 20)->nullable()->unique()->after('email');
            $table->string('nip', 30)->nullable()->unique()->after('nik');
            $table->string('nuptk', 30)->nullable()->unique()->after('nip');
            $table->string('tempat_lahir', 100)->nullable()->after('nuptk');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->enum('agama', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'])->nullable()->after('tanggal_lahir');
            $table->text('alamat')->nullable()->after('agama');
            $table->string('telepon', 20)->nullable()->after('alamat');
            $table->string('foto_profil')->nullable()->after('telepon');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nik', 'nip', 'nuptk', 'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'telepon', 'foto_profil']);
        });
    }
};
