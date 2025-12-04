<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // user login (boleh kosong kalau belum login)
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');

            // ✅ ubah relasi dokter jadi string nama dokter
            $table->string('dokter');

            // ✅ ubah relasi hewan jadi string (opsional)
            $table->string('hewan')->nullable();

            // ✅ jenis layanan
            $table->enum('service_type', ['Konsultasi', 'Pemeriksaan', 'Vaksinasi'])->nullable();

            // ✅ tanggal dan jam janji
            $table->date('tanggal');
            $table->string('jam');

            // ✅ nomor antrian & status
            $table->integer('queue_number')->default(1);
            $table->string('status')->default('Menunggu');

            // ✅ data umum
            $table->string('nama');
            $table->string('alamat');
            $table->string('email');
            $table->string('telepon');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
