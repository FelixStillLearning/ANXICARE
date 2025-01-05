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
        Schema::create('pasien', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
            $table->string('no_telp', 15)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->text('alamat')->nullable();
            $table->text('riwayat_penyakit')->nullable();
            $table->enum('tingkat_kecemasan', ['ringan', 'sedang', 'berat'])->nullable();
            $table->text('gejala')->nullable();
            $table->enum('preferensi_psikolog', ['pria', 'wanita', 'tidak_peduli'])->nullable();
            $table->enum('status_pernikahan', ['Belum Menikah', 'Menikah', 'Cerai'])->nullable();
            $table->string('pekerjaan', 100)->nullable();
            $table->string('kontak_darurat', 15)->nullable();
            $table->text('catatan_psikolog')->nullable();
            $table->integer('skor_kesehatan_mental')->nullable();
            $table->timestamp('terakhir_login')->nullable();
            $table->integer('jumlah_sesi')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasien');
    }
};
