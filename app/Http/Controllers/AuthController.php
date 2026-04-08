<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan Halaman Login
     */
    public function showLogin() 
    { 
        return view('auth.login'); 
    }

    /**
     * Menampilkan Halaman Register
     */
    public function showRegister() 
    { 
        return view('auth.register'); 
    }

    /**
     * Proses Registrasi (Siswa)
     */
    public function register(Request $request) 
    {
        // Validasi input (Ditambah NIS & Kelas)
        $request->validate([
            'name'     => 'required|string|max:255',
            'nis'      => 'required|string|max:20|unique:users', 
            'kelas'    => 'required|string|max:50',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed', 
        ]);

        // Membuat user baru di database
        User::create([
            'name'     => $request->name,
            'nis'      => $request->nis,      
            'kelas'    => $request->kelas,    
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'siswa', 
        ]);

        return redirect()->route('login')->with('success', 'Registrasi Berhasil! Silahkan Login.');
    }

    /**
     * Proses Login (Mendukung Email ATAU NIS)
     */
    public function login(Request $request) 
    {
        // 1. Validasi input (name="email" di HTML bisa diisi email atau nis)
        $request->validate([
            'email'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // 2. CEK LOGIKA: Apakah inputan mengandung format @gmail.com? 
        // Jika iya, cari di kolom 'email'. Jika bukan, cari di kolom 'nis'.
        $loginType = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'nis';

        // 3. Masukkan ke dalam pengecekan kredensial
        $credentials = [
            $loginType => $request->email, 
            'password' => $request->password
        ];

        // 4. Lakukan proses login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect berdasarkan role
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.index');
            }
            
            return redirect()->route('siswa.index');
        }

        // Jika gagal, balikkan dengan pesan error
        return back()->withErrors([
            'email' => 'NIS/Email atau Password salah!',
        ])->onlyInput('email');
    }

    /**
     * Proses Logout
     */
    public function logout(Request $request) 
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}