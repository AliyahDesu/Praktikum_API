<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan Halaman Form Login
    public function create(): View
    {
        return view('auth.login');
    }

    // Memproses Percobaan Login
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        // Admin dilempar ke manajemen event, Student dilempar ke katalog biasa
        $destination = Auth::user()->can('manage-events')
            ? route('events.manage')
            : route('events.index');

        return redirect()->intended($destination);
    }

    // Memproses Aksi Logout
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
