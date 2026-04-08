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
        Schema::table('aspirasis', function (Blueprint $table) {
            // Cek dan tambah kolom id_kategori
            if (!Schema::hasColumn('aspirasis', 'id_kategori')) {
                $table->integer('id_kategori')->after('id');
            }

            // Cek dan tambah kolom identitas siswa
            if (!Schema::hasColumn('aspirasis', 'nis')) {
                $table->string('nis')->nullable()->after('id_kategori');
            }
            if (!Schema::hasColumn('aspirasis', 'nama')) {
                $table->string('nama')->nullable()->after('nis');
            }
            if (!Schema::hasColumn('aspirasis', 'kelas')) {
                $table->string('kelas')->nullable()->after('nama');
            }

            // Cek dan tambah kolom detail laporan
            if (!Schema::hasColumn('aspirasis', 'lokasi')) {
                $table->string('lokasi')->nullable()->after('kelas');
            }
            if (!Schema::hasColumn('aspirasis', 'ket')) {
                $table->text('ket')->nullable()->after('lokasi');
            }
            if (!Schema::hasColumn('aspirasis', 'gambar')) {
                $table->string('gambar')->nullable()->after('ket');
            }

            // Cek dan tambah kolom status & feedback
            if (!Schema::hasColumn('aspirasis', 'status')) {
                $table->string('status')->default('Menunggu')->after('gambar');
            }
            if (!Schema::hasColumn('aspirasis', 'feedback')) {
                $table->text('feedback')->nullable()->after('status');
            }
            if (!Schema::hasColumn('aspirasis', 'tanggapan_siswa')) {
                $table->text('tanggapan_siswa')->nullable()->after('feedback');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aspirasis', function (Blueprint $table) {
            $table->dropColumn([
                'id_kategori', 'nis', 'nama', 'kelas', 
                'lokasi', 'ket', 'gambar', 'status', 
                'feedback', 'tanggapan_siswa'
            ]);
        });
    }
};