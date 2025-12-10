<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservation;
use Carbon\Carbon;


class UpdateTransactionStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:transaction-expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengubah status transaksi pending menjadi expired setelah 60 menit';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //hapus record dimana status bukan paid jika melebihi expired_at
        $deletedRows = Reservation::where('status', '!=', 'PAID')
            ->where('expired_at', '<', Carbon::now())
            ->forceDelete();

        $this->info("Berhasil menghapus {$deletedRows}");
    }
}
