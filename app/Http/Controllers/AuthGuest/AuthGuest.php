<?php

namespace App\Http\Controllers\AuthGuest;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use App\Models\Guest;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Registration\GuestRegistrationRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Cookie;

class AuthGuest extends Controller
{
    /**
     * Display the login view.
     * public function LoginGuestView(): View
     *{
     *   return view('authguest.login');
     *}
     */
    

    /**
     * Handle an incoming authentication request.
     */
    public function LoginGuest(LoginRequest $request)
    {
        // 1. Dapatkan kredensial yang sudah divalidasi oleh LoginRequest
        $credentials = $request->validated();

        // 2. Coba untuk mengautentikasi pengguna
        if (!Auth::guard('guest')->attempt($credentials)) {
            // Jika autentikasi gagal, kembalikan respons error
            return response()->json([
                'message' => 'Email or password provided is incorrect.'
            ], 401); // 401 Unauthorized
        }

        try {
            //code...
            // Buat token dengan nama yang aman (memiliki default value).
            $user = Guest::where('email', $credentials['email'])->first();
            
            // 4. Hapus token lama untuk mencegah token menumpuk (opsional tapi disarankan)
            $user->tokens()->delete();

            // 5. Buat token baru untuk user
            // Nama token bisa diambil dari device_name, dengan default value
            $deviceName = $request->input('device_name', 'auth-token');
            $token = $user->createToken($deviceName, ['role:guest']); 

            return response()->json([
                'success' => true,
                'message' => 'Login success.',
                'user' => new UserResource($user),
            ], 200)->cookie(
                'auth_token',                   
                $token->plainTextToken,     
                60,                    
                '/',                   
                config('app.env') === 'production' ? config('session.domain') : null, 
                config('app.env') === 'production',
                true                            
            ); // 200 Success

        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed guest to Login: ' . $th->getMessage());
            
            $errorMessage = 'Login failed due to an unexpected server error.';

            $errorDetails = null;
            if (app()->environment('local')) {
                $errorDetails = [
                    'message' => $th->getMessage(),
                    'trace' => $th->getTraceAsString()
                ];
            }

            return response()->json([
                'success' => false,
                'message' => $errorMessage, 
                'error'   => $errorDetails 
            ], 500); // 500 Internal Server Error
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function LogoutGuest(Request $request)
    {
        try {
            //code...
            Auth::guard('web')->logout();
            
            // 2. Invalidate session lama dan regenerate token (keamanan)
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // 3. Buat "forget cookie" untuk dikirim ke browser.
            //    Ini memberitahu browser untuk menghapus cookie 'auth_token'.
            //    Pastikan path dan domain-nya SAMA PERSIS seperti saat Anda membuatnya.
            $cookie = Cookie::forget(
                'auth_token', // Nama cookie
                '/',          // Path
                config('app.env') === 'production' ? config('session.domain') : null // Domain
            );

            // 4. Kirim respons JSON... DAN lampirkan "forget cookie"
            return response()->json([
                'success' => true,
                'message' => 'Logout successful.'
            ], 200)->withCookie($cookie); // <-- Lampirkan cookie di sini

        } catch (\Throwable $th) {
            //throw $th;
            // Catat error ke log untuk debugging.
            Log::error('failed to logout: ' . $th->getMessage());
            
            $errorMessage = 'Logout failed due to an unexpected server error.';

            $errorDetails = null;
            if (app()->environment('local')) {
                $errorDetails = [
                    'message' => $th->getMessage(),
                    'trace' => $th->getTraceAsString()
                ];
            }

            return response()->json([
                'success' => false,
                'message' => $errorMessage, 
                'error'   => $errorDetails 
            ], 500);
        }
    }


	//register
	/**
     * Display the registration view.
     * public function RegisterGuestView(): View
     *{
     *    return view('authguest.register');
     *}
     */
    

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function RegisterGuest(GuestRegistrationRequest $request)
    {
        try {
                $user = DB::transaction(function () use ($request) {
                    // 1. Ambil data yang sudah tervalidasi.
                    $validatedData = $request->validated();

                    // 2. Hash password sebelum disimpan.
                    $validatedData['password'] = Hash::make($validatedData['password']);
                    
                    // 3. Buat user dengan data yang sudah aman.
                    $user = Guest::create($validatedData);

                    // 4. Trigger event registrasi.
                    event(new Registered($user));
                    
                    // Kembalikan user agar bisa digunakan di luar closure.
                    return $user;
                });


            // Buat token dengan nama yang aman (memiliki default value).
            $token = $user->createToken($request->input('device_name', 'auth-token'),['role:guest']);
                
            // 4. Kembalikan respons sukses.
            return response()->json([
                'success' => true,
                'message' => 'Registration success.',
                'data' => new UserResource($user),
            ], 201)->cookie(
                'auth_token',                   
                $token->plainTextToken,     
                60,                    
                '/',                   
                config('app.env') === 'production' ? config('session.domain') : null, 
                config('app.env') === 'production',
                true                            
            ); // 201 Created

        } catch (\Exception $e) {
            Log::error('failed guest to register: ' . $e->getMessage());
            
            $errorMessage = 'Registration failed due to an unexpected server error.';

            $errorDetails = null;
            if (app()->environment('local')) {
                $errorDetails = [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ];
            }

            return response()->json([
                'success' => false,
                'message' => $errorMessage, 
                'error'   => $errorDetails 
            ], 500); // 500 Internal Server Error
        }
    }
}
