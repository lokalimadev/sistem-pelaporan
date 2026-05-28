<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;

class OtentikasiController extends Controller
{
    // Menampilkan halaman form login
    public function tampilkanFormLogin()
    {
        return view('otentikasi.login');
    }

    // Menampilkan halaman registrasi pelapor
    public function tampilkanFormDaftar()
    {
        return view('otentikasi.daftar');
    }

    // Menampilkan halaman reset password
    public function tampilkanFormResetPassword()
    {
        return view('otentikasi.lupa_sandi');
    }

    // Memproses data login yang dikirim pengguna
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required',
        ], [
            'login.required' => 'Email atau username wajib diisi!',
            'password.required' => 'Password wajib diisi!',
        ]);

        $login = trim($request->login);
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $kredensial = [
            $field => $login,
            'password' => $request->password,
        ];

        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();
            $pengguna = Auth::user();

            if (!$pengguna->status_aktif) {
                Auth::logout();
                return back()->withErrors(['login' => 'Akun Anda telah dinonaktifkan oleh Super Admin!'])->onlyInput('login');
            }

            return $this->redirectBerdasarkanRole($pengguna);
        }

        return back()->withErrors([
            'login' => 'Email / username atau password yang Anda masukkan salah.',
        ])->onlyInput('login');
    }

    // Memproses registrasi akun pelapor baru
    public function prosesDaftar(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'phone_number' => 'required|string|max:15|unique:users,phone_number',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'username.unique' => 'Username sudah dipakai akun lain.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone_number.unique' => 'Nomor HP sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $pengguna = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'status_aktif' => true,
        ]);

        Auth::login($pengguna);
        $request->session()->regenerate();

        return redirect()->route('pelapor.riwayat')->with('sukses', 'Akun pelapor berhasil dibuat. Silakan mulai kirim laporan.');
    }

    // Memproses kirim email link reset
    public function prosesResetEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Format email tidak valid!',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
                    ? back()->with('sukses', 'Tautan reset password telah dikirim ke email Anda.')
                    : back()->withErrors(['email' => 'Email tidak ditemukan di sistem kami.'])->onlyInput('email');
    }

    // Menampilkan halaman form reset password baru
    public function tampilkanFormResetToken(Request $request, $token)
    {
        return view('otentikasi.reset_sandi', ['request' => $request, 'token' => $token]);
    }

    // Memproses form simpan password baru
    public function prosesResetSandi(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required' => 'Email wajib diisi!',
            'password.required' => 'Password baru wajib diisi!',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('sukses', 'Password berhasil direset. Silakan login kembali.')
                    : back()->withErrors(['email' => 'Gagal mereset password. Token tidak valid atau kedaluwarsa.']);
    }

    public function redirectGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors([
                'login' => 'Login Google gagal diproses. Silakan coba lagi.',
            ]);
        }

        $pengguna = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($pengguna) {
            $pengguna->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);
        } else {
            $pengguna = User::create([
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'Pelapor SIPP',
                'username' => $this->buatUsernameDariEmail($googleUser->getEmail()),
                'email' => $googleUser->getEmail(),
                'password' => Str::random(40),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'role' => 'user',
                'status_aktif' => true,
            ]);
        }

        if (!$pengguna->status_aktif) {
            return redirect()->route('login')->withErrors([
                'login' => 'Akun Anda telah dinonaktifkan oleh Super Admin!',
            ]);
        }

        Auth::login($pengguna);
        $request->session()->regenerate();

        return $this->redirectBerdasarkanRole($pengguna);
    }

    private function buatUsernameDariEmail(?string $email): string
    {
        $base = $email ? Str::slug(Str::before($email, '@')) : 'pelapor';
        $base = $base !== '' ? $base : 'pelapor';

        $candidate = $base;
        $counter = 1;

        while (User::where('username', $candidate)->exists()) {
            $counter++;
            $candidate = $base . $counter;
        }

        return $candidate;
    }

    private function redirectBerdasarkanRole($pengguna)
    {
        switch ($pengguna->role) {
            case 'super_admin':
                return redirect()->route('super-admin.dasbor');
            case 'admin_bidang':
                return redirect()->route('admin-bidang.dasbor');
            case 'petugas_lapangan':
                return redirect()->route('petugas-lapangan.dasbor');
            default:
                return redirect()->route('pelapor.riwayat');
        }
    }

    // Memproses fungsi logout
    public function prosesKeluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->to(route('beranda') . '#login');
    }
}
