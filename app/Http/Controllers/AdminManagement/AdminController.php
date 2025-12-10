<?php

namespace App\Http\Controllers\AdminManagement;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function GetAllAdmins(){
        try {
            //code...
            $Admins = Admin::all();

            return response()->json([
                'message' => 'get guests data success.',
                'data' => $Admins,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            //throw $th;
            Log::error('failed to get admins data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get admins data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    public function DeleteAdmin(String $id){
        try {
            //code...
            //ambil semua data roomtype, kirimkan kedalam format json beserta pesan dan status
            $Admin = Admin::where('id', $id)->delete();

            return response()->json([
                'message' => 'delete admin data success.',
                'data' => $Admin,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            //throw $th;
            Log::error('failed to delete admin: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to delete admin  due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }
}
