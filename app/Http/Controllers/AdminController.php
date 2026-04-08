<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Menampilkan Dashboard Admin dengan Fitur Filter & Pagination
     */
    public function index(Request $request) 
    {
        // Proteksi Keamanan: Hanya role admin yang bisa masuk
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('siswa.index')->with('error', 'Akses ditolak!');
        }

        // Ambil data aspirasi beserta relasi kategorinya
        $query = Aspirasi::with('kategori')->orderBy('created_at', 'DESC');

        // Logika Filter Rentang Tanggal
        if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
            $query->whereBetween('created_at', [$request->tgl_mulai . ' 00:00:00', $request->tgl_selesai . ' 23:59:59']);
        } elseif ($request->filled('tgl_mulai')) {
            $query->whereDate('created_at', '>=', $request->tgl_mulai);
        } elseif ($request->filled('tgl_selesai')) {
            $query->whereDate('created_at', '<=', $request->tgl_selesai);
        }

        // PERBAIKAN DI SINI: Gunakan paginate() bukan get() agar mendukung link pagination
        $aspirasis = $query->paginate(10); 
        
        $kategoris = Kategori::all();
        
        return view('admin.index', compact('aspirasis', 'kategoris'));
    }

    /**
     * Fungsi Update Status & Simpan Tanggapan (Feedback)
     */
    public function update(Request $request, $id) 
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Proses,Selesai',
            'feedback' => 'required|string', 
        ]);

        $aspirasi = Aspirasi::findOrFail($id);
        
        $aspirasi->status = $request->status;
        $aspirasi->feedback = $request->feedback;

        if ($aspirasi->save()) {
            return redirect()->route('admin.index')->with('success', 'Tanggapan dan status berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data.');
    }

    /**
     * Fungsi Cetak Laporan (Print) - Tetap menggunakan get() karena ingin cetak SEMUA hasil filter
     */
    public function cetakLaporan(Request $request)
    {
        $query = Aspirasi::with('kategori')->orderBy('created_at', 'ASC');

        if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
            $query->whereBetween('created_at', [$request->tgl_mulai . ' 00:00:00', $request->tgl_selesai . ' 23:59:59']);
        } elseif ($request->filled('tgl_mulai')) {
            $query->whereDate('created_at', '>=', $request->tgl_mulai);
        } elseif ($request->filled('tgl_selesai')) {
            $query->whereDate('created_at', '<=', $request->tgl_selesai);
        }

        $data = $query->get();
        return view('admin.cetak', compact('data'));
    }

    /**
     * Menambah Kategori Baru
     */
    public function storeKategori(Request $request) 
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    /**
     * Menghapus Kategori (Dengan Cek Relasi)
     */
    public function destroyKategori($id)
    {
        $kategori = Kategori::findOrFail($id);
        
        $cek = Aspirasi::where('id_kategori', $id)->exists();
        if ($cek) {
            return redirect()->back()->with('error', 'Gagal menghapus! Kategori ini masih digunakan oleh beberapa laporan.');
        }

        $kategori->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }
}