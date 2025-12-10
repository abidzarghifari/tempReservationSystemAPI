<?php

namespace App\Http\Controllers\AuthGuest;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Guest;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Registration\GuestRegistrationRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Cookie;

class AuthGuestStatefull extends Controller
{

    public function RegisterGuest(GuestRegistrationRequest $request)
    {
        try {
				$user = DB::transaction(function () use ($request) {
					$validatedData = $request->validated();

					$validatedData['password'] = Hash::make($validatedData['password']);

					$user = Guest::create($validatedData);

					event(new Registered($user));

					Auth::guard('guest')->login($user); 
				
					return $user;
				});

				return response()->json([
					'success' => true,
					'message' => 'Registration success. User is now logged in.',
					'data' => new UserResource($user),
				], 201); // 201 Created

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

	public function LoginGuest(LoginRequest $request)
	{
		try {
			$credentials = $request->validated();

			if (!Auth::guard('guest')->attempt($credentials)) {
				return response()->json([
					'success' => false,
					'message' => 'Email or password provided is incorrect.'
				], 401); // 401 Unauthorized
			}
			
			$request->session()->regenerate();
			
			$user = Auth::guard('guest')->user();
			
			return response()->json([
				'success' => true,
				'message' => 'Login success.',
				'data' => new UserResource($user), 
			], 200);

		} catch (\Throwable $th) {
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

    
    public function LogoutGuest(Request $request)
    {
        try {

			$sessionCookieName = config('session.cookie');
            Auth::guard('guest')->logout();
            
            $request->session()->invalidate();
            $request->session()->regenerateToken();

			$cookie = Cookie::forget(
                $sessionCookieName,
                config('session.path'),
                config('session.domain')
            );

            return response()->json([
                'success' => true,
                'message' => 'Logout successful.'
            ], 200)->withCookie($cookie);

        } catch (\Throwable $th) {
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



}
