<?php

namespace App\Http\Controllers\Autentikasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class MasukController extends Controller
{
    /**
     * Generate soal CAPTCHA baru dan simpan ke session
     */
    private function generateCaptcha()
    {
        $a = rand(1, 15);
        $b = rand(1, 15);
        $ops = ['+', '-', 'x'];
        $op = $ops[array_rand($ops)];

        if ($op === '+') {
            $answer = $a + $b;
            $question = "{$a} + {$b} = ?";
        } elseif ($op === '-') {
            // Pastikan hasil selalu positif
            if ($a < $b) [$a, $b] = [$b, $a];
            $answer = $a - $b;
            $question = "{$a} - {$b} = ?";
        } else {
            $a = rand(1, 9);
            $b = rand(1, 9);
            $answer = $a * $b;
            $question = "{$a} × {$b} = ?";
        }

        session(['captcha_question' => $question, 'captcha_answer' => $answer]);
    }

    /**
     * Halaman Login Mahasiswa
     */
    public function index()
    {
        $this->generateCaptcha();
        return view('autentikasi.masuk');
    }

    /**
     * Halaman Login Administrator
     */
    public function masukAdmin()
    {
        return view('autentikasi.admin_masuk');
    }

    /**
     * Halaman Daftar Mahasiswa
     */
    public function daftar()
    {
        return view('autentikasi.daftar');
    }

    /**
     * Proses Login
     */
    public function prosesMasuk(Request $request)
    {
        // 1. Validasi CAPTCHA — blokir jika session tidak ada atau jawaban kosong
        $captchaInput  = $request->input('captcha_answer');
        $captchaAnswer = session('captcha_answer');

        // Jika session tidak ada (expired/belum generate), tolak dan minta ulang
        if (is_null($captchaAnswer)) {
            $this->generateCaptcha();
            return back()
                ->withErrors(['captcha_answer' => 'Sesi verifikasi kedaluwarsa. Silakan coba lagi.'])
                ->onlyInput('email');
        }

        // Jawaban tidak boleh kosong dan harus berupa angka yang cocok
        if ($captchaInput === null || $captchaInput === '' || ((int) $captchaInput !== (int) $captchaAnswer)) {
            $this->generateCaptcha();
            return back()
                ->withErrors(['captcha_answer' => 'Jawaban verifikasi salah. Silakan coba lagi.'])
                ->onlyInput('email');
        }

        // 2. Validasi kredensial
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            session()->forget(['captcha_question', 'captcha_answer']); // Hapus captcha setelah login

            $user = Auth::user();
            if ($user->role === 'admin' || $user->role === 'super_admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Admin!');
            }

            if (!$user->profil) {
                return redirect()->route('profil.lengkapi')->with('info', 'Selamat datang! Silakan lengkapi profil Anda terlebih dahulu untuk mulai mengajukan magang.');
            }

            return redirect()->route('dashboard')->with('success', 'Selamat datang kembali! Anda berhasil masuk.');
        }

        $this->generateCaptcha(); // Buat soal baru jika login gagal
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Proses Login Khusus Admin
     */
    public function prosesMasukAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Pastikan yang login adalah admin
            if ($user->role === 'admin' || $user->role === 'super_admin') {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard')->with('success', 'Panel Admin Berhasil Diakses.');
            }

            // Jika bukan admin, paksa logout dan kembalikan ke login admin dengan error
            Auth::logout();
            return redirect()->route('admin.login')->withErrors([
                'email' => 'Akses ditolak! Akun Anda tidak memiliki otoritas Administrator.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Kredensial admin tidak valid.',
        ])->onlyInput('email');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('beranda');
    }
}
