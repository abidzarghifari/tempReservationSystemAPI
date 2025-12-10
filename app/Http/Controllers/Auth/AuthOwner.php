<?php

namespace App\Http\Controllers\Auth;//Ini adalah keyword atau kata kunci yang disediakan oleh PHP. Keyword ini memberitahu interpreter PHP bahwa kode yang ada di dalam file ini akan berada di bawah "ruang nama" yang didefinisikan setelahnya.Setiap kata yang dipisahkan oleh tanda backslash (\) merepresentasikan sebuah tingkatan atau hirarki, mirip seperti struktur folder pada sistem file Anda.

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Registration\OwnerRegistrationRequest;


class AuthOwner extends Controller
{
	//login=======================================================================================================
    /**
     * Display the login view.
     * 
     * public function loginOwnerview(): View
    *{
    *    return view('auth.login');
    *}
     */
    

    /**
     * Handle an incoming authentication request.
     */
    public function LoginOwner(LoginRequest $request)
    {
        // 1. Dapatkan kredensial yang sudah divalidasi oleh LoginRequest
        $credentials = $request->validated();

        // 2. Coba untuk mengautentikasi pengguna
        if (!Auth::attempt($credentials)) {
            // Jika autentikasi gagal, kembalikan respons error
            return response()->json([
                'message' => 'Email or password provided is incorrect.'
            ], 401); // 401 Unauthorized
        }

        try {
            //code...
            // Buat token dengan nama yang aman (memiliki default value).
            $user = User::where('email', $credentials['email'])->first();
            
            // 4. Hapus token lama untuk mencegah token menumpuk (opsional tapi disarankan)
            $user->tokens()->delete();

            // 5. Buat token baru untuk user
            // Nama token bisa diambil dari device_name, dengan default value
            $deviceName = $request->input('device_name', 'auth-token');
            $token = $user->createToken($deviceName, ['role:owner']); // Menambahkan ability 'role:owner'


            // 4. Kembalikan respons sukses.
            return response()->json([
                'message' => 'login succes.',
                'user' => $user,
                'token' => $token->plainTextToken,
            ], 200); 

        } catch (\Throwable $th) {
            //throw $th;
            // Catat error ke log untuk debugging.
            Log::error('failed to login: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to login due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);// internal server eror
        }
    }


    /**
     * Destroy an authenticated token.
     */
    public function LogoutOwner(Request $request)
    {
        try {
            //code...
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'message' => 'logout succesful.'
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            // Catat error ke log untuk debugging.
            Log::error('failed to logout: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to logout due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);// internal server eror 
        }
    }


	//register=====================================================================================================
	/**
     * Display the registration view.
     

    *public function registerOwnerview(): View
    *{
    *    return view('auth.register');
    *}
    */

    /**
     * Handle an incoming registration request.
     * 
     */
    public function RegisterOwner(OwnerRegistrationRequest $request)
    {

        //dd($request->headers->all());
        try {
                $user = DB::transaction(function () use ($request) {
                    // 1. Ambil data yang sudah tervalidasi.
                    $validatedData = $request->validated();

                    // 2. (PERBAIKAN KRITIS) Hash password sebelum disimpan.
                    $validatedData['password'] = Hash::make($validatedData['password']);
                    
                    // 3. Buat user dengan data yang sudah aman.
                    $user = User::create($validatedData);

                    // 4. Trigger event registrasi.
                    event(new Registered($user));
                    
                    // Kembalikan user agar bisa digunakan di luar closure.
                    return $user;
                });

            // Buat token dengan nama yang aman (memiliki default value).
            $token = $user->createToken($request->input('device_name', 'auth-token'),['role:owner']);

            // 4. Kembalikan respons sukses.
            return response()->json([
                'message' => 'registration succes.',
                'data' => $user,
                'token' => $token->plainTextToken,
            ], 201); // 201 Created

        } catch (\Exception $e) {
            // Catat error ke log untuk debugging.
            Log::error('failed to owner register: ' . $e->getMessage());
            

            $errorData = [
                'message' => 'failed owner to register due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $e->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);// 500 Internal Server Error
        }
    }
}
