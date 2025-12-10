<?php

namespace App\Http\Controllers\ProfileManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileGuestUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Cookie;

class GuestProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function getguestprofile(Request $request)
    {
        try {
            /**
             * ambil data dari user yang terautentikasi saat ini
             */
            $user = new UserResource($request->user());

            
            return response()->json([
                'success' => true,
                'message' => 'get data succes.',
                'data' => $user,
            ], 200);
            
        } catch (\Throwable $th) {
            Log::error('failed guest to register: ' . $th->getMessage());
            
            $errorMessage = 'Failed to get user data due to a server error.';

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
     * Update the user's profile information.
     */
    public function updateguestprofile(ProfileGuestUpdateRequest $request)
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
                'success' => true,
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
    public function deleteguestprofile(Request $request)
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
            $sessionCookieName = config('session.cookie');
            $request->user()->currentAccessToken()->delete();

            $user->delete();

            $cookie = Cookie::forget(
                $sessionCookieName,
                config('session.path'),
                config('session.domain')
            );

            return response()->json([
                'success' => true,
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

    public function updateguestpassword(Request $request)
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
                'success' => true,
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
