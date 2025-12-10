<?php

namespace App\Http\Controllers\ReservationManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        Log::info('Midtrans Webhook Received', $payload); // Logging untuk debugging

        // ============== SECURITY: Validasi Signature ==============================

        if (! $this->isValidSignature($payload)) {
            Log::error('Invalid Signature Midtrans', $payload);
            return response()->json(['message' => 'Invalid Signature'], 403);
        }

        // Ambil data penting
        $orderId = $payload['order_id'];
        $transactionStatus = $payload['transaction_status'];
        
        // =============== Idempotency Check =========================================
        $order = Reservation::where('invoice_code', $orderId)->first();

        if (! $order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Cek apakah order SUDAH pernah diproses/sukses sebelumnya?
        // Jika status di DB sudah 'paid' atau 'settlement', jangan proses lagi.
        if ($order->status === 'PAID' || $order->status === 'settlement') {
            Log::info("Order $orderId sudah diproses sebelumnya, skip.");
            return response()->json(['message' => 'Order already processed'], 200);
        }

        // ============ Update Status) ===============================================
        
        $this->updateOrderStatus($order, $transactionStatus, $payload);

        return response()->json(['message' => 'Webhook processed'], 200);
    }

    /**
     * Fungsi Independen untuk Validasi Signature (Security)
     */
    private function isValidSignature(array $payload): bool
    {
        $serverKey = config('app.midtrans_server_key'); 

        // Rumus Midtrans: order_id + status_code + gross_amount + ServerKey
        $input = $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . $serverKey;
        
        // Generate hash SHA512
        $signature = hash('sha512', $input);

        // Bandingkan dengan signature yang dikirim Midtrans
        // Gunakan hash_equals() untuk mencegah "Timing Attack"
        return hash_equals($signature, $payload['signature_key']);
    }

    /**
     * Helper untuk update status (Clean Code)
     */
    private function updateOrderStatus($order, $status, $payload)
    {
        switch ($status) {
            case 'capture':
                // Untuk kartu kredit, cek fraud_status
                if (isset($payload['fraud_status']) && $payload['fraud_status'] == 'accept') {
                    $order->update(['status' => 'PAID']);
                }
                break;
            case 'settlement':
                // Pembayaran sukses (selain kartu kredit)
                $order->update(['status' => 'PAID']);
                break;
            case 'pending':

                $expiryTime = $payload['expiry_time'] ?? null;
                $paymentChannel = $this->getPaymentChannel($payload);

                $order->update([
                        'status' => 'PENDING',
                        'expired_at' => $expiryTime,
                        'payment_channel' => $paymentChannel
                ]);

                break;
            case 'deny':
            case 'expire':
            case 'cancel':
                $order->update(['status' => 'CANCELED']);
                break;
        }
    }

    private function getPaymentChannel(array $payload): string
    {
        $paymentType = $payload['payment_type'] ?? 'unknown';

        // 1. Cek Virtual Account (BCA, BNI, BRI, dll)
        if ($paymentType == 'bank_transfer') {
            if (isset($payload['va_numbers']) && count($payload['va_numbers']) > 0) {
                return strtoupper($payload['va_numbers'][0]['bank']); // Return "BCA", "BNI", dll
            }
            
            // Khusus Permata (kadang struktur payloadnya beda di versi lama)
            if (isset($payload['permata_va_number'])) {
                return 'PERMATA';
            }
        }

        // 2. Cek E-Channel (Mandiri Bill)
        if ($paymentType == 'echannel') {
            return 'MANDIRI_BILL'; // Atau 'MANDIRI'
        }

        // 3. Cek Convenience Store (Indomaret/Alfamart)
        if ($paymentType == 'cstore') {
            return strtoupper($payload['store'] ?? 'ALFAMART'); 
        }

        // 4. Lainnya (Gopay, Qris, Shopeepay, Credit Card)
        // Biasanya nama payment_type sudah cukup jelas
        return strtoupper(str_replace('_', ' ', $paymentType));
    }
}