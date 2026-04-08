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
       Schema::create('aspirasis', function (Blueprint $table) {
        $table->id();
        $table->string('nis');
        $table->string('nama');
        $table->string('kelas');
        $table->unsignedBigInteger('id_kategori');
        $table->string('lokasi');
        $table->text('ket');
        $table->string('gambar')->nullable();
        
        $table->enum('status', ['Menunggu', 'Proses', 'Selesai'])->default('Menunggu');
        $table->text('feedback')->nullable(); 
        $table->text('tanggapan_siswa')->nullable(); 
        
        
        $table->timestamps();

        // Foreign key ke tabel kategori
        $table->foreign('id_kategori')->references('id')->on('kategoris')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasis');
    }
};
