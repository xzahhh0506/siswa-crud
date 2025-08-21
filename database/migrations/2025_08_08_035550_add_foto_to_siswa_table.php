<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('siswa', function (Blueprint $table) {
        // Tambahkan kolom 'foto' setelah kolom 'jurusan'
        // `nullable()` berarti kolom ini boleh kosong (tidak semua siswa wajib punya foto)
        $table->string('foto')->nullable()->after('jurusan');
    });
}
    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            //
        });
    }
};
