<?php

namespace App\Http\Controllers\ProfileManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileOwnerUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Cookie;

class OwnerProfileController extends Controller
{
    /**
     * Display the user's profile form.
    */
    public function getownerprofile(Request $request)
    {
        try {
            /**
             * ambil data dari user yang terautentikasi saat ini
             */
            $user = new UserResource($request->user());

            return response()->json([
                'message' => 'get data succes.',
                'data' => $user,
            ], 200);
            
        } catch (\Throwable $th) {
            //throw $th;
            // Catat error ke log untuk debugging.
            Log::error('failed to get user data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get user data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);// internal server eror
        }
    }

    /**
     * Update the user's profile information.
     */
    public function updateownerprofile(ProfileOwnerUpdateRequest $request)
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        try {
            //code...
            $request->user()->save();

            $user = new UserResource($request->user());

            return response()->json([
                'message' => 'update data succes.',
                'data' => $user,
            ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to update user data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to update user data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
        
    }

    /**
     * Delete the user's account.
     */
    public function deleteownerprofile(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        try {
            //code...
            /**
             * logout the authenticate user (revoke the token)
             * delete user
             */
            /**if stateless
             * $request->user()->currentAccessToken()->delete(); 
             */
            $sessionCookieName = config('session.cookie');
            Auth::logout();
            
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $user->delete();

            $cookie = Cookie::forget(
                $sessionCookieName,
                config('session.path'),
                config('session.domain')
            );

            return response()->json([
                'message' => 'delete account succes.',
                'data' => $user,
            ], 200)->withCookie($cookie);
        } catch (\Throwable $th) {
            //throw $th;
            //throw $th;
            Log::error('failed to delete user account: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to delete user account due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }

        
    }

    public function updateownerpassword(Request $request)
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        try {
            //code...
            $request->user()->update([
                'password' => Hash::make($validated['password']),
            ]);

            return response()->json([
                'message' => 'password update success.',
            ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to update user password: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to update user password due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }
}
