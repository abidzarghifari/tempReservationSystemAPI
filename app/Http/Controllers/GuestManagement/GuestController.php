<?php

namespace App\Http\Controllers\GuestManagement;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GuestController extends Controller
{
    public function GetAllGuests(){
        try {
            //code...
            $Guests = Guest::all();

            return response()->json([
                'success' => true,
                'message' => 'get guests data success.',
                'data' => $Guests,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            //throw $th;
            Log::error('failed to get guests data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get guests data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }   
    }
}
