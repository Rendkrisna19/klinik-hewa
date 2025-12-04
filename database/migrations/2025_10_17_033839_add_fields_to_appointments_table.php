<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('appointments', function (Blueprint $table) {
        if (!Schema::hasColumn('appointments', 'hewan')) {
            $table->string('hewan')->nullable();
        }
        if (!Schema::hasColumn('appointments', 'keluhan')) {
            $table->text('keluhan')->nullable();
        }
        if (!Schema::hasColumn('appointments', 'status')) {
            $table->string('status')->default('Menunggu Konfirmasi');
        }
    });
}

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['dokter', 'jam', 'nama', 'alamat', 'email', 'telepon', 'tanggal']);
        });
    }
};
