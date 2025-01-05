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
        Schema::create('psikolog', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama', 100);
            $table->text('alamat')->nullable(); // Ubah ke text untuk alamat panjang
            $table->string('foto', 100)->nullable();
            $table->string('jenis_kelamin', 10); // Fleksibel jika ada opsi baru
            $table->string('no_telp', 15);
            $table->date('tanggal_lahir');
            $table->string('spesialisasi', 100)->nullable();
            $table->integer('pengalaman_tahun')->nullable();
            $table->string('gelar', 100)->nullable();
            $table->decimal('biaya_konsultasi', 10, 2)->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        
            // Tambahkan indeks untuk performa
            $table->index('nama');
            $table->index('spesialisasi');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('psikolog');
    }
};
