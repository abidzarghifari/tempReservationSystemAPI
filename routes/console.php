<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Reservation;
use Carbon\Carbon;

/**
 * penjadwalan tugas menghapus expired transaction dari reservasi
 */
Artisan::command('delete:expired-transaction', function () {

        //hapus record dimana status bukan paid jika melebihi expired_at
        $deletedRows = Reservation::where('status', '!=', 'PAID')
            ->where('expired_at', '<', Carbon::now())
            ->forceDelete();

        $this->info("Berhasil menghapus {$deletedRows}");

})->purpose('Delete expired transaction');

Schedule::command('delete:expired-transaction')->everyFiveSeconds();



Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
