<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // Tambahkan ini agar Log::error berfungsi
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Konfigurasi Midtrans dari file config/services.php
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = config('services.midtrans.is_sanitized');
        Config::$is3ds = config('services.midtrans.is_3ds');
    }

    public function show($uuid)
    {
        $payment = Payment::with(['booking.property', 'booking.user'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Buat transaksi Midtrans jika belum ada token
        if (!$payment->snap_token) {
            $this->createMidtransTransaction($payment);
        }

        return view('payments.show', compact('payment'));
    }

    private function createMidtransTransaction($payment)
    {
        $orderId = 'ORDER-' . $payment->transaction_id;

        $transactionDetails = [
            'order_id' => $orderId,
            'gross_amount' => (int) $payment->amount,
        ];

        $itemDetails = [
            [
                'id' => $payment->booking->property->id,
                'price' => (int) $payment->amount,
                'quantity' => 1,
                'name' => 'Booking Fee - ' . substr($payment->booking->property->title, 0, 40), // Limit panjang nama
            ]
        ];

        $customerDetails = [
            'first_name' => $payment->booking->user->name,
            'email' => $payment->booking->user->email,
            'phone' => $payment->booking->user->phone ?? '08123456789',
        ];

        $params = [
            'transaction_details' => $transactionDetails,
            'item_details' => $itemDetails,
            'customer_details' => $customerDetails,
            'enabled_payments' => $this->getEnabledPayments($payment->payment_method),
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            $payment->update([
                'midtrans_order_id' => $orderId,
                'snap_token' => $snapToken,
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans Error: ' . $e->getMessage());
        }
    }

    private function getEnabledPayments($method)
    {
        // Peta metode pembayaran jika ingin spesifik, atau default semua
        $paymentMap = [
            'qris' => ['qris'],
            'gopay' => ['gopay'],
            'shopeepay' => ['shopeepay'],
            'bank_transfer' => ['bank_transfer'],
            'credit_card' => ['credit_card'],
        ];

        // Jika method null, kembalikan array kosong (Midtrans akan enable semua yang aktif di dashboard)
        return $paymentMap[$method] ?? [];
    }

    public function callback(Request $request)
    {
        try {
            $notification = new Notification();

            $orderId = $notification->order_id;
            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status ?? 'accept';

            // Cari payment berdasarkan midtrans_order_id
            $payment = Payment::where('midtrans_order_id', $orderId)->firstOrFail();

            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $this->setPaymentSuccess($payment);
                }
            } elseif ($transactionStatus == 'settlement') {
                $this->setPaymentSuccess($payment);
            } elseif ($transactionStatus == 'pending') {
                $payment->update(['status' => 'pending']);
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $this->setPaymentFailed($payment);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Payment Callback Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function setPaymentSuccess($payment)
    {
        $payment->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        $payment->booking->update(['status' => 'confirmed']);
    }

    private function setPaymentFailed($payment)
    {
        $payment->update(['status' => 'failed']);
        $payment->booking->update(['status' => 'cancelled']);

        // Kembalikan status properti jadi available jika booking batal
        $payment->booking->property->update(['status' => 'available']);
    }

    public function adminIndex()
    {
        $payments = Payment::with(['booking.user', 'booking.property'])
            ->latest()
            ->paginate(10);

        return view('admin.payments.index', compact('payments'));
    }

    public function adminShow($uuid)
    {
        $payment = Payment::with(['booking.user', 'booking.property'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('admin.payments.show', compact('payment'));
    }

    public function updateStatus(Request $request, $uuid)
    {
        // FIX: Gunakan where('uuid') karena parameter URL adalah uuid, bukan ID integer
        $payment = Payment::where('uuid', $uuid)->firstOrFail();

        $validated = $request->validate([
            'status' => 'required|in:pending,paid,failed,expired',
        ]);

        $payment->update($validated);

        if ($validated['status'] === 'paid') {
            $payment->update(['paid_at' => now()]);
            $payment->booking->update(['status' => 'confirmed']);
        } elseif (in_array($validated['status'], ['failed', 'expired'])) {
            $payment->booking->update(['status' => 'cancelled']);
            $payment->booking->property->update(['status' => 'available']);
        }

        return redirect()->back()
            ->with('success', 'Status pembayaran berhasil diupdate!');
    }
}
