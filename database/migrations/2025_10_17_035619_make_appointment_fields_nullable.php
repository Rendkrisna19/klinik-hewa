<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Tambah kolom baru jika belum ada
            if (!Schema::hasColumn('appointments', 'dokter')) {
                $table->string('dokter')->nullable();
            }
            if (!Schema::hasColumn('appointments', 'jam')) {
                $table->string('jam')->nullable();
            }
            if (!Schema::hasColumn('appointments', 'nama')) {
                $table->string('nama')->nullable();
            }
            if (!Schema::hasColumn('appointments', 'alamat')) {
                $table->string('alamat')->nullable();
            }
            if (!Schema::hasColumn('appointments', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('appointments', 'telepon')) {
                $table->string('telepon')->nullable();
            }
            if (!Schema::hasColumn('appointments', 'tanggal')) {
                $table->date('tanggal')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Hapus kolom jika rollback
            $table->dropColumn([
                'dokter', 'jam', 'nama', 'alamat', 'email', 'telepon', 'tanggal'
            ]);
        });
    }
};
