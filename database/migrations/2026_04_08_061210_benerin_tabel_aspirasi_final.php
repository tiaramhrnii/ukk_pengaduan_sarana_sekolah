<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aspirasis', function (Blueprint $table) {
            // Kita cek satu-satu, yang belum ada langsung kita buatin
            if (!Schema::hasColumn('aspirasis', 'id_kategori')) $table->integer('id_kategori')->nullable()->after('id');
            if (!Schema::hasColumn('aspirasis', 'nis')) $table->string('nis')->nullable()->after('id_kategori');
            if (!Schema::hasColumn('aspirasis', 'nama')) $table->string('nama')->nullable()->after('nis');
            if (!Schema::hasColumn('aspirasis', 'kelas')) $table->string('kelas')->nullable()->after('nama');
            if (!Schema::hasColumn('aspirasis', 'lokasi')) $table->string('lokasi')->nullable()->after('kelas');
            if (!Schema::hasColumn('aspirasis', 'ket')) $table->text('ket')->nullable()->after('lokasi');
            if (!Schema::hasColumn('aspirasis', 'gambar')) $table->string('gambar')->nullable()->after('ket');
            if (!Schema::hasColumn('aspirasis', 'status')) $table->string('status')->default('Menunggu')->after('gambar');
            if (!Schema::hasColumn('aspirasis', 'feedback')) $table->text('feedback')->nullable();
            if (!Schema::hasColumn('aspirasis', 'tanggapan_siswa')) $table->text('tanggapan_siswa')->nullable();
        });
    }

    public function down(): void
    {
        
    }
};