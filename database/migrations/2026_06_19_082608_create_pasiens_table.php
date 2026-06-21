<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
    {
        Schema::create('pasiens', function (Blueprint $table) {
            $table->id();
            $table->string('no_rm', 15)->unique();
            $table->string('nik', 16)->unique();
            $table->string('nama_pasien', 100);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 50);
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('no_hp', 15);
            $table->enum('jenis_pasien', ['BPJS', 'NON-BPJS']);
            $table->string('nomor_bpjs', 20)->nullable();
            $table->timestamps();

            // Index untuk mempercepat pencarian pendaftaran & rekam medis
            $table->index('no_rm');
            $table->index('nik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pasiens');
    }
};
