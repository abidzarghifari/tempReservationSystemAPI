<?php

namespace App\Http\Controllers\RoomManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoomType;
use App\Http\Requests\RoomType\RoomTypeRequest;
use Illuminate\Contracts\Support\ValidatedData;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Support\Facades\Log;

class RoomTypeController extends Controller
{
    public function GetAllRoomTypes(){
        try {
            //code...
            //ambil semua data roomtype, kirimkan kedalam format json beserta pesan dan status
            $RoomType = RoomType::all();

            return response()->json([
                'succes' => true,
                'message' => 'get roomtype data success.',
                'data' => $RoomType,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to get roomtype data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get roomtype data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }

    }

    public function GetRoomTypeById(String $id){
        try {
            //code...
            //ambil semua data roomtype, kirimkan kedalam format json beserta pesan dan status
            $RoomType = RoomType::where('id', $id)->get();

            return response()->json([
                'succes' => true,
                'message' => 'get roomtype data success.',
                'data' => $RoomType,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to get roomtype data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get roomtype data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    /**
     * function below is to create new RoomType
     * the authorization and validation has been doing in RoomTypeRequest
     * 
     * how it work:
     * 1. get the validated data
     * 2. save the media first
     * 3. save the validated data with mediaPath
     */
    public function CreateRoomType(RoomTypeRequest $request){
        
        // 1. Ambil semua data yang sudah divalidasi.
        $validatedData = $request->validated();

        if($request->hasFile('media')){
            try {
                // Simpan file dan dapatkan path-nya.
                $path = $request->file('media')->store('room_types', 'public');
                // Tambahkan path ke array data yang akan disimpan.
                $validatedData['media_path'] = $path;
            } catch (\Exception $e) {
                // Catat error ke log untuk debugging.
                Log::error('fail to upload roomtype media: ' . $e->getMessage());

                // Kembalikan respons error yang jelas ke client.
                return response()->json([
                    'message' => 'fail to upoad the media.',
                    'error' => $e->getMessage()
                ], 500); // 500 Internal Server Error
            }
        }
        
        try {
            $roomType = RoomType::create($validatedData);

            // Optional: Anda bisa trigger event di sini jika perlu.
            // event(new RoomTypeCreated($roomType));

            // 4. Kembalikan respons sukses.
            return response()->json([
                'succes' => true,
                'message' => 'roomType success created.',
                'data' => $roomType
            ], 201); // 201 Created

        } catch (\Throwable $th) {
            // Catat error ke log untuk debugging.
            Log::error('failed to create roomType to database: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to create roomType to database due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }

    }

    public function UpdateRoomType(Request $request, String $id){
        try {
            //code...
            /**
             * validate the input
             * update the request by the id of the input
             * return the success massage, data and the status code
             */
            $validatedData = $request->validateWithBag('updateRoomType', [
                'name' => ['nullable', 'string', 'max:255', 'unique:rooms,name'],
                'price' => ['nullable', 'integer', 'min:0'],
                'ac' => ['sometimes', 'boolean'],
                'tv' => ['sometimes', 'boolean'],
                'wifi' => ['sometimes', 'boolean'],
                'heater' => ['sometimes', 'boolean'],
                'free_breakfast' => ['sometimes', 'boolean'],
                'free_laundry' => ['sometimes', 'boolean'],
                'deskription' => ['nullable', 'string'],
                'media' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ]);

            if($request->hasFile('media')){
                try {
                    // Simpan file dan dapatkan path-nya.
                    $path = $request->file('media')->store('room_types', 'public');
                    // Tambahkan path ke array data yang akan disimpan.
                    $validatedData['media_path'] = $path;
                } catch (\Exception $e) {
                    // Catat error ke log untuk debugging.
                    Log::error('fail to upload roomtype media: ' . $e->getMessage());

                    // Kembalikan respons error yang jelas ke client.
                    return response()->json([
                        'message' => 'fail to upoad the media.',
                        'error' => $e->getMessage()
                    ], 500); // 500 Internal Server Error
                }
            }

            $roomtype = RoomType::where('id', $id)->update($validatedData);
             
            return response()->json([
                'succes' => true,
                'message' => 'roomType success updated.',
                'data' => $roomtype
            ], 201); // 201 Created

        } catch (\Throwable $th) {
            //throw $th;
            // Catat error ke log untuk debugging.
            Log::error('failed to update roomType to database: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to update roomType to database due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }

    }

    public function DeleteRoomType(String $id){
        try {
            //code...
            /**
             * get the data
             * find it and delete
             * return massage, data and the status code
             */
            $roomtype = RoomType::where('id',$id)->delete();
            return response()->json([
                'succes' => true,
                'message' => 'roomType success to delete.',
                'data' => $roomtype
            ], 201); // 201 Created

        } catch (\Throwable $th) {
            //throw $th;
            // Catat error ke log untuk debugging.
            Log::error('failed to delete roomType to database: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to delete roomType to database due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }
}
