<?php

namespace App\Http\Controllers;
use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * Halaman login. Pengguna yang sudah login langsung diarahkan ke dashboard.
     */
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }

        return view('auth.login');
    }

    /**
     * Proses login: validasi -> Auth::attempt() -> regenerasi session.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Ganti ID session setelah autentikasi (mencegah session fixation)
            $request->session()->regenerate();

            // Data tambahan di session (terpisah dari status login)
            session(['last_login' => now()->format('Y-m-d H:i:s')]);

            return redirect()->intended(route('dashboard.index'))
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->onlyInput('email');
    }

    /**
     * Logout: hapus status login, matikan session, buat token CSRF baru.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function redirectToGoogle()
{
    return Socialite::driver('google')->redirect();
}



public function handleGoogleCallback()
{
    //$googleUser = Socialite::driver('google')->user();
    $googleUser = Socialite::driver('google')
                               ->SetHttpClient(new Client(['verify'=>false]))
                               ->stateless()
                               ->user();


    $email_user = $googleUser->email;
    //dd($email_user);

//cek apakah email ada
    $user = User::where ('email', $email_user)->first();

// jika ada -> redirect dashboard
if($user){
    Auth::login($user);
      session(['last_login' => now()]);
        return redirect()->intended(route('dashboard.index'));
    }

    // - jika tidak -> redirect ke halaman login + info errornya
    return redirect()->route('auth.login')
            ->withErrors('Email '.$email_user.' tidak dikenali!');


    /** Kode untuk autentikasi dan redirect */
}
}
