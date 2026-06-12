<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function getreport(Request $request)
    {
        try {
            /**
             * data yang dibutuhkan
			 * //data bulanan
			 * 1. $monthlyIncome
			 * 2. $upcomingGuest
			 * 3. $monthlyOccupancy  
			 * 
			 * //grafik tahunan
			 * 3. $incomePerMonth = [];
			 * 4. $reservationsPerMonth = [];
			 * 
			 * //laporan kamar
			 * $Rooms
             */

			//income bulanan ==========
			$monthlyIncome = Reservation::query()
					->where('status', 'PAID')
					->whereMonth('checkin_date', now()->month) // bulan
					->whereYear('checkin_date', now()->year)   //tahun ini (penting agar tidak tercampur tahun lalu)
					->sum('total_payment'); 

			$upcomingGuest = Reservation::where('status', 'PAID')
							 ->where('checkin_date', '>', now()) 
							->count();
			
			//okupansi bulanan ========= 
			$totalRooms = Room::count();
			$daysInMonth = now()->daysInMonth; //jumlah hari bulan ini
			$totalCapacity = $totalRooms * $daysInMonth; //kapasitas ruang bulan ini

			$soldNights = Reservation::where('status', 'PAID')
						 ->whereMonth('checkin_date', now()->month)
						 ->whereYear('checkin_date', now()->year)
						 ->get()
						 ->sum(function ($reservation) {
								// Menghitung selisih hari (durasi menginap)
								$start = Carbon::parse($reservation->checkin_date);
								$end = Carbon::parse($reservation->checkout_date);
								return $end->diffInDays($start);
							});
			
			// Hitung Persentase
			$monthlyOccupancy = $totalCapacity > 0 ? round(($soldNights / $totalCapacity) * 100, 1) : 0;


			//statistik tahunan ============
			// 1. Eksekusi SATU query untuk mengambil pendapatan dan jumlah reservasi sekaligus
			$monthlyStats = Reservation::select(
					//DB::raw('MONTH(checkin_date) as month'), //kode ini kompatible untuk mysql 
					DB::raw("CAST(strftime('%m', checkin_date) AS INTEGER) as month"),//sedangkan kode ini kompatible untuk sqlite
                    DB::raw('SUM(total_payment) as total_income'), // Poin 3: Pendapatan
					DB::raw('COUNT(id) as total_reservations')     // Poin 4: Total Reservasi
				)
				->where('status', 'PAID')
				->whereYear('checkin_date', date('Y')) // Filter Tahun Ini
				->groupBy('month')
				->orderBy('month')
				->get()
				->keyBy('month'); // PENTING: Menjadikan angka bulan (1-12) sebagai key array

			// 2. Siapkan array kosong untuk menampung hasil akhir (Jan - Des)
			$incomePerMonth = [];
			$reservationsPerMonth = [];

			// 3. Loop dari bulan 1 sampai 12 untuk mengisi data
			// Ini memastikan jika bulan Maret tidak ada penjualan, nilainya tetap 0 (bukan null/error)
			for ($i = 1; $i <= 12; $i++) {
				$stat = $monthlyStats->get($i); // Ambil data berdasarkan bulan

				$incomePerMonth[] = $stat ? $stat->total_income : 0;
				$reservationsPerMonth[] = $stat ? $stat->total_reservations : 0;
			}
			// Hasilnya berupa array [100000, 250000, 0, ... dst sampai bulan 12]


			$rooms = Room::with('Roomtype')
			// 1. MENGHITUNG TOTAL PENDAPATAN BULAN INI (Aggregate)
			->withSum(['reservations as current_month_income' => function ($query) {
				$query->where('status', 'PAID')
					->whereMonth('checkin_date', now()->month)
					->whereYear('checkout_date', now()->year);
			}], 'total_payment')
			// 2. MENCARI CHECKIN TERDEKAT (Subquery Select)
			->addSelect(['next_checkin' => Reservation::select('checkin_date')
				->whereColumn('room_id', 'rooms.id') 
				->where('status', 'PAID')
				->where('checkin_date', '>', now())
				->orderBy('checkin_date', 'asc')
				->limit(1)
			])
			// 3. STATUS KAMAR (Cek apakah sedang terisi saat ini)
			// Kita gunakan boolean exists: 1 (Occupied) atau 0 (Available)
			->withExists(['reservations as is_occupied' => function ($query) {
				$query->where('status', 'PAID')
					->where('checkin_date', '<=', now()) // Sudah checkin
					->where('checkout_date', '>', now()); // Belum checkout
			}])
			
			->withCount(['reservations as current_month_bookings' => function ($query) {
				$query->where('status', 'PAID')
					->whereMonth('checkin_date', now()->month)
					->whereYear('checkin_date', now()->year);
			}])
			->get();

            return response()->json([
				'success' => true,
				'message' => 'Get data success.', // Typo fix: succes -> success
				'data' => [
					'monthly_income'    => $monthlyIncome,
					'upcoming_guests'   => $upcomingGuest,
					'monthly_occupancy' => $monthlyOccupancy,
					'chart_income'      => $incomePerMonth,      
					'chart_reservations'=> $reservationsPerMonth,
					'rooms'             => $rooms                
				]
			], 200);
            
        } catch (\Throwable $th) {
            // Catat error ke log untuk debugging.
            Log::error('failed to get user data: ' . $th->getMessage());
            
            $errorData = [
                'message' => 'Failed to get report data due to server error.'
            ];

            if (app()->environment('local')) {
                $errorData['error'] = $th->getMessage();
            }

            // 5. Kembalikan respons error jika database gagal.
            return response()->json($errorData, 500);// internal server eror
        }
    }
}
