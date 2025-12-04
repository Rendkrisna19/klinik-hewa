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
    Schema::table('appointments', function (Blueprint $table) {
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['dokter', 'jam', 'nama', 'alamat', 'email', 'telepon', 'tanggal']);
        });
    }
};
