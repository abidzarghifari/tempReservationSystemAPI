<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        /**
         * apabila terjadi lupa password anda perlu mengirimkan email, fungsi ini akan memvalidasi email
         */
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        /**
         * Password::sendResetLink(...): Ini adalah inti dari fungsi ini. Password adalah sebuah Facade di Laravel yang menyediakan akses mudah ke layanan password broker. Tugasnya adalah menangani semua logika di balik reset password.
         * sendResetLink(...): Method ini melakukan beberapa hal:
         * 1. Mencari pengguna di database berdasarkan alamat email yang diberikan.
         * 2. Jika pengguna ditemukan, ia akan membuat token reset password yang unik dan aman.
         * 3. Menyimpan token ini di tabel password_reset_tokens bersama dengan email pengguna.
         * 4. Mengirimkan email kepada pengguna yang berisi link untuk mereset password (link tersebut menyertakan token yang baru dibuat).
         * $request->only('email'): Ini mengambil hanya field email dari semua data request.
         * 
         * */

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($status)]);
        
        /**
         * $status: Method sendResetLink akan mengembalikan sebuah string status yang menandakan hasil dari operasi tersebut. Contohnya:
         * Password::RESET_LINK_SENT: Jika email berhasil dikirim.
         * Password::INVALID_USER: Jika tidak ada pengguna dengan email tersebut di database.
         * Password::THROTTLED: Jika pengguna terlalu sering meminta reset dalam waktu singkat.
         * jika berhasil:back(): Sama, mengembalikan pengguna ke halaman sebelumnya. ->withInput($request->only('email')): Mengirim kembali input yang sebelumnya dimasukkan oleh pengguna (yaitu alamat emailnya). Ini berguna agar pengguna tidak perlu mengetik ulang emailnya di form.
         * ->withErrors(['email' => __($status)]): Mengirimkan pesan kesalahan yang spesifik untuk field email. __($status) akan menerjemahkan status kegagalan (misalnya, Password::INVALID_USER menjadi "Kami tidak dapat menemukan pengguna dengan alamat email tersebut."). 
         */
    }
}
