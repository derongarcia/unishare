<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showAuth(){
        return view('auth.auth');
    }

    public function login(Request $request): RedirectResponse{
        $credentials = $request->validateWithBag('login', [
            'email' => ['required', 'email'],
            'password' => ['required', 'string']
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))){
            return back()   //mengembalikan user ke halaman form login
            ->withErrors(['email' => 'Email atau password salah.'], 'login')    //$request->validate() yang gagal tapi dengan pesan
            ->onlyInput('email'); 
        }

        $request->session()->regenerate();
        return $this->redirectByRole();
    }


    public function register(Request $request): RedirectResponse{
        $validate = $request->validateWithBag('register', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create($validate);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
        ->route('dashboard')
        ->with('status', 'Akun berhasil dibuat. Selamat datang di Unishare');
    }

    public function logout(Request $request): RedirectResponse{
        Auth::logout();

        $request->session()->invalidate();  //hapus data session
        $request->session()->regenerateToken(); //buat token CSRF baru

        return redirect()
        ->route('login')
        ->with('status', 'Kamu sudah logout');

    }

    private function redirectByRole(): RedirectResponse{  // admin diarahkan ke /admin
        $tujuan = Auth::user()->isAdmin()
        ? route('admin.dashboard')
        : route('dashboard');

        return redirect()->intended($tujuan);
    }
}
