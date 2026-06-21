<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_registrasi', 20)->unique();
            $table->foreignId('pasien_id')->constrained('pasiens')->onDelete('cascade');
            $table->foreignId('dokter_id')->constrained('dokters')->onDelete('cascade');
            $table->foreignId('poli_id')->constrained('polis')->onDelete('cascade');
            $table->date('tanggal_daftar');
            $table->text('keluhan');
            $table->integer('nomor_antrian');
            $table->enum('status', ['Menunggu', 'Diperiksa', 'Selesai', 'Batal'])->default('Menunggu');

            $table->enum('jenis_pembayaran', ['Tunai', 'BPJS'])->default('Tunai');

            $table->timestamps();

            // Optimasi query filter laporan harian dan pencarian registrasi
            $table->index('nomor_registrasi');
            $table->index('tanggal_daftar');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
