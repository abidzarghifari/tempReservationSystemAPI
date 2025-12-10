<?php

namespace App\Http\Controllers\RoomManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Room\RoomRequest;
use App\Models\Room;
use Illuminate\Support\Facades\Log;

class RoomController extends Controller
{
    public function GetAllRooms(){
        try {
            //code...
            //ambil semua data rooms, kirimkan kedalam format json beserta pesan dan status
            $Rooms = Room::all();

            return response()->json([
                'succes' => true,
                'message' => 'get rooms data success.',
                'data' => $Rooms,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to get rooms data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get rooms data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    public function GetRoomById(String $id){
        try {
            //code...
            //ambil semua data roomtype, kirimkan kedalam format json beserta pesan dan status
            $Room = Room::where('id', $id)->get();

            return response()->json([
                'succes' => true,
                'message' => 'get room data success.',
                'data' => $Room,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to get room data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get room data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    public function GetRoomsByRoomType(String $id){
        try {
            //code...
            //ambil semua data roomtype, kirimkan kedalam format json beserta pesan dan status
            $Room = Room::where('type_id', $id)->get();

            return response()->json([
                'succes' => true,
                'message' => 'get room data success.',
                'data' => $Room,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to get room data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get room data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    public function CreateRoom(RoomRequest $request){
        try {
            //code...
            $validatedData = $request->validated();

            $room = Room::create($validatedData);

            // Optional: Anda bisa trigger event di sini jika perlu.
            // event(new RoomTypeCreated($roomType));

            // 4. Kembalikan respons sukses.
            return response()->json([
                'succes' => true,
                'message' => 'room success created.',
                'data' => $room
            ], 201); // 201 Created
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to create room: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to create room due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    public function UpdateRoom(Request $request, String $id){
        try {
            //code...
            $validatedData = $request->validateWithBag('updateRoom', [
                'name' => ['nullable', 'string', 'max:255', 'unique:rooms,name'],
                'type_id' => ['nullable', 'integer', 'exists:room_types,id'],
                'number' => ['nullable', 'integer', 'min:0']
            ]);

            $room = Room::where('id', $id)->update($validatedData);
             
            return response()->json([
                'succes' => true,
                'message' => 'room success updated.',
                'data' => $room
            ], 201); // 201 Created

        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to update room: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to update room data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    public function DeleteRoom(String $id){
        try {
            //code...
            //ambil semua data roomtype, kirimkan kedalam format json beserta pesan dan status
            $Room = Room::where('id', $id)->delete();

            return response()->json([
                'succes' => true,
                'message' => 'delete room data success.',
                'data' => $Room,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to delete room: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to delete room  due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }
}
