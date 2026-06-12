<?php

namespace App\Http\Controllers\ReservationManagement;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Reservation\ReservationRequest;
use Illuminate\Http\Request;
use App\Models\Room;
use Illuminate\Support\Facades\Log;
use App\Models\Reservation;
use Illuminate\Auth\Events\Validated;
use Illuminate\Contracts\Support\ValidatedData;
use illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class ReservationController extends Controller
{
    public function GetAllReservations(){
        try {
            //code...
            $Reservations = Reservation::all();

            return response()->json([
                'succes' => true,
                'message' => 'get reservations data success.',
                'data' => $Reservations,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to get reservations data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get reservations data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    public function GetReservationById(String $id){
        try {
            //code...
            $Reservations = Reservation::where('id', $id)->get();

            return response()->json([
                'succes' => true,
                'message' => 'get reservation data success.',
                'data' => $Reservations,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to get reservation data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get reservation data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    public function GetReservationsByRoom(String $id){
        try {
            //code...
            $Reservations = Reservation::where('room_id', $id)->get();

            return response()->json([
                'succes' => true,
                'message' => 'get reservation data success.',
                'data' => $Reservations,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to get reservation data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get reservation data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    public function GetReservationsByGuest(Request $request){
        try {
            //code...
            //$Reservations = Reservation::where('guest_id', $request->user()->id)->get();
            $Reservations = Reservation::with('room.Roomtype')->where('guest_id', $request->user()->id)->latest()->get();

            return response()->json([
                'succes' => true,
                'message' => 'get reservation data success.',
                'data' => $Reservations,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to get reservation data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get reservation data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    
            
    /** request item: 
     * 
     * 'guest_id'
     * 'room_id'
     * 'checkin_date'
     * 'checkout_date'
     * 'special_request'
     * 'total_payment'
     * 
     *  saved plus:
     * 'invoice_code'
     * 'reservation_date'
    */

    public function CreateReservation(ReservationRequest $request){
        // Mulai Transaksi
        DB::beginTransaction();

        try {

            // 1. DATA PREPARATION & CALCULATION =======================
            //get guest_id
            $customer = Auth::user();

            //get room info
            $item = Room::with('Roomtype')->findOrFail($request->room_id);

            //count totalpayment
            $checkIn  = Carbon::parse($request->checkin_date);
            $checkOut = Carbon::parse($request->checkout_date);
            $quantityItem = $checkIn->diffInDays($checkOut);
            if ($quantityItem == 0) {
                $quantityItem = 1;
            }
            $pricePerNight = $item->Roomtype->price;
            $calculatedTotal = $pricePerNight * $quantityItem;
            
            //create invoice_code
            $orderId = 'ORDER-' . uniqid();


            //SIMPAN KE DATABASE ========================================
            /** data from validated item that taken: 
             * 'room_id'
             * 'checkin_date'
             * 'checkout_date'
             * 'special_request'
             * 
             *  data from this function:
             * 'guest_id'
             * 'total_payment'
             * 'invoice_code'
             * 'reservation_date'
             */
            
            $dataToSave = $request->validated();
            $dataToSave['guest_id'] = $customer->id;//get total payment
            $dataToSave['reservation_date'] = Carbon::today();
            $dataToSave['invoice_code'] = $orderId;
            $dataToSave['total_payment'] = $calculatedTotal; // TIMPA harga input user dengan hitungan server

            


            // 3. PROSES MIDTRANS =========================================
            Config::$serverKey = config('app.midtrans_server_key');
            Config::$isProduction = config('app.midtrans_is_production');
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $calculatedTotal, // Pastikan integer
                ],
                'item_details' => [
                    [
                        'id' => $item->id, // Konsisten pakai $item
                        'price' => (int) $pricePerNight,
                        'quantity' => $quantityItem,
                        'name' => substr('Sewa Kamar ' . $item->name, 0, 50),
                    ],
                ],
                'customer_details' => [
                    'first_name' => $customer->name,
                    'last_name' => '', 
                    'email' => $customer->email,
                ],
            ];

            // Dapatkan Snap Token
            $snapToken = Snap::getSnapToken($params);

            $dataToSave['snap_token'] = $snapToken;
            $Reservations = Reservation::create($dataToSave);
            
            // COMMIT TRANSAKSI
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Reservation created successfully.',
                'data' => $Reservations,
                'snapToken' => $snapToken, 
            ], 200);
                
        } catch (\Throwable $th) {
            // Jika ada error di tahap manapun (DB atau Midtrans), batalkan penyimpanan DB
            DB::rollBack();

            Log::error('failed to create reservation: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to create reservation due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
                $errorData['trace'] = $th->getTraceAsString();
            }

            return response()->json($errorData, 500);
        }
    }

    public function UpdateReservation(Request $request, String $id){
        try {
            //code...
            $validatedData = $request->validateWithBag('updateReservation', [
                'room_id' => ['nullable', 'integer', 'exists:rooms,id'],  
                'total_payment' => ['nullable', 'numeric', 'min:0'],
                'payment_status' => ['nullable', 'boolean'], 
                'special_request' => ['nullable', 'string', 'max:500'],
                'checkin_date' => ['nullable', 'date', 'date_format:Y-m-d', 'after_or_equal:today'],
                'checkout_date' => ['nullable', 'date', 'date_format:Y-m-d', 'after:checkin_date'],
            ]);

            $validatedData['reservation_date'] = Carbon::today();

            $Reservations = Reservation::where('id',$id)->update($validatedData);

            return response()->json([
                'succes' => true,
                'message' => 'reservation success to update.',
                'data' => $Reservations,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to update reservation data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to update reservation data due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    
    public function UpdateIsCheckinStatus(Request $request, String $id){
        try {     
            //update checkin status hanya bisa dilakukan jika isCheckin masih false
            // 1. Cari data atau lempar 404 jika tidak ketemu
            $reservation = Reservation::findOrFail($id);

            //  Cek jika sudah checkin
            if ($reservation->is_checked_in) {
                return response()->json([
                    'success' => false,
                    'message' => 'Guest is already checked in.'
                ], 400); // 400 Bad Request
            }

            $reservation->update(['is_checked_in' => true]);
            
            //update field is_fill di model Room dimana id nya sama dengan $reservation->room_id
            $room = Room::find($reservation->room_id);
            if ($room) {
                $room->update(['is_fill' => true]);
            }

            return response()->json([
                'succes' => true,
                'message' => 'reservation success to update.',
                'data' => $reservation,
            ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to update is Checkin Status: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to update is Checkin Status due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

    public function UpdateIsCompletedStatus(Request $request, String $id){
        try {     
            //update checkin status hanya bisa dilakukan jika isCompleted masih false
            // 1. Cari data atau lempar 404 jika tidak ketemu
            $reservation = Reservation::findOrFail($id);

            //  Cek jika sudah checkout
            if ($reservation->is_completed) {
                return response()->json([
                    'success' => false,
                    'message' => 'Guest is already check_out.'
                ], 400); // 400 Bad Request
            }

            $reservation->update(['is_completed' => true]);

            $room = Room::find($reservation->room_id);
            if ($room) {
                $room->update(['is_fill' => false]);
            }

            return response()->json([
                'succes' => true,
                'message' => 'reservation success to update.',
                'data' => $reservation,
            ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            Log::error('failed to update is Checkin Status: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to update is Checkin Status due to a server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);
        }
    }

}
