<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{

    public function index()
    {
        return view('login');
    }

    public function auth(LoginRequest $request)
{
    $credentials = $request->validated();

    // Coba login secara eksplisit
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        // TES 1: Jika baris ini keluar, Auth BERHASIL tapi masalahnya di Redirect/Route/Middleware
        dd('BERHASIL LOGIN! ID User: ' . Auth::id() . ' | Role ID: ' . Auth::user()->role_id);

        return redirect()->route('dashboard');
    }

    // TES 2: Jika baris ini keluar, Auth GAGAL di level Password/Hash
    dd('GAGAL AUTH: ATTEMPT MENOLAK', [
        'input_email' => $request->email,
        'user_di_db' => \App\Models\User::where('email', $request->email)->first()
    ]);
}

    public function logout(Request $request) // <-- diperbaiki di sini
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah keluar aplikasi!');
    }
}