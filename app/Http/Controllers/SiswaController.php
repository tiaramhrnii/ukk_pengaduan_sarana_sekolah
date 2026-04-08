<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    /**
     * Menampilkan halaman input aspirasi dan histori KHUSUS milik siswa tersebut
     */
    public function index() 
    {
        // 1. PENGAMAN: Jika yang login adalah admin, arahkan ke dashboard admin
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.index');
        }

        // 2. Ambil data kategori agar muncul di dropdown Form Siswa
        $kategoris = Kategori::all(); 
        
        // 3. Ambil histori aspirasi (Filter berdasarkan NIS siswa yang login)
        $aspirasis = Aspirasi::with('kategori')
            ->where('nis', Auth::user()->nis)
            ->orderBy('created_at', 'DESC')
            ->get(); 

        return view('siswa.index', compact('kategoris', 'aspirasis'));
    }

    /**
     * Menyimpan data aspirasi baru ke database
     */
    public function store(Request $request) 
    {
        // 1. Validasi input
        $request->validate([
            'id_kategori' => 'required',
            'lokasi'      => 'required|string',
            'ket'         => 'required|string',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        // 2. Logika Upload Gambar
        $namaGambar = null;
        if ($request->hasFile('gambar')) {
            $namaGambar = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads'), $namaGambar);
        }

        // 3. Simpan data (Kolom nis, nama, kelas sekarang sudah aman karena sudah dimigrate)
        Aspirasi::create([
            'nis'            => Auth::user()->nis,
            'nama'           => Auth::user()->name,
            'kelas'          => Auth::user()->kelas,
            'id_kategori'    => $request->id_kategori,
            'lokasi'         => $request->lokasi,
            'ket'            => $request->ket,
            'gambar'         => $namaGambar,
            'status'         => 'Menunggu',
        ]);

        return redirect()->back()->with('success', 'Laporan aspirasi berhasil dikirim!');
    }

    /**
     * Menyimpan tanggapan balik dari siswa
     */
    public function tanggapi(Request $request, $id)
    {
        $request->validate([
            'tanggapan_siswa' => 'required|string'
        ]);

        $aspirasi = Aspirasi::findOrFail($id);
        
        // Pastikan hanya pemilik laporan yang bisa kasih tanggapan balik
        if ($aspirasi->nis != Auth::user()->nis) {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        $aspirasi->update([
            'tanggapan_siswa' => $request->tanggapan_siswa
        ]);

        return redirect()->back()->with('success', 'Tanggapan Anda berhasil dikirim!');
    }
}