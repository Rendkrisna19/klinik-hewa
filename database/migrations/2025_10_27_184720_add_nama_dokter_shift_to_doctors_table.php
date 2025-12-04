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
        Schema::table('doctors', function (Blueprint $table) {
            // Tambahkan kolom nama_dokter setelah id
            $table->string('nama_dokter')->after('id');
            // Tambahkan kolom shift setelah nama_dokter, boleh null
            $table->string('shift')->nullable()->after('nama_dokter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['nama_dokter', 'shift']);
        });
    }
};
