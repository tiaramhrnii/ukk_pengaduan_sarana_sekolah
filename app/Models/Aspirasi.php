<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    // 1. Tentukan nama tabel yang digunakan di database
    protected $table = 'aspirasis';

    // 2. Tentukan Primary Key (Defaultnya 'id')
    protected $primaryKey = 'id';

    /**
     * 3. Mass Assignment (Kolom yang boleh diisi)
     * PASTIKAN 'status' dan 'feedback' ada di sini agar Admin bisa update data!
     */
    protected $fillable = [
        'nis', 
        'nama',
        'kelas',
        'id_kategori', 
        'lokasi', 
        'ket', 
        'gambar',
        'status',          
        'feedback',         
        'tanggapan_siswa',  
    ];

    /**
     * 4. Relasi ke tabel Kategori
     * Menghubungkan id_kategori di tabel aspirasis ke id di tabel kategoris
     */
    public function kategori() 
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id');
    }

    /**
     * 5. Relasi ke tabel Siswa
     * Menghubungkan nis di tabel aspirasis ke nis di tabel siswas
     */
    public function siswa() 
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }
}