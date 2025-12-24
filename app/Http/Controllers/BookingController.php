<?php

// app/Http/Controllers/BookingController.php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create($slug)
    {
        $property = Property::where('slug', $slug)->firstOrFail();

        if ($property->status !== 'available') {
            return redirect()->back()
                ->with('error', 'Property tidak tersedia untuk booking');
        }

        return view('bookings.create', compact('property'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'visit_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
            'payment_method' => 'required|in:qris,bank_transfer,credit_card,gopay,shopeepay',
        ]);

        $property = Property::findOrFail($validated['property_id']);

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'property_id' => $property->id,
            'booking_date' => now(),
            'visit_date' => $validated['visit_date'],
            'status' => 'pending',
            'notes' => $validated['notes'],
        ]);

        // Create payment (booking fee 5% dari harga property)
        $bookingFee = $property->price * 0.05;

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $bookingFee,
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
        ]);

        // Update property status
        $property->update(['status' => 'booked']);

        return redirect()->route('payment.show', $payment->uuid)
            ->with('success', 'Booking berhasil dibuat! Silakan lakukan pembayaran');
    }

    public function userBookings()
    {
        $bookings = Booking::with(['property', 'payment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.bookings', compact('bookings'));
    }

    public function adminIndex()
    {
        $bookings = Booking::with(['user', 'property', 'payment'])
            ->latest()
            ->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $booking->update($validated);

        // If cancelled, make property available again
        if ($validated['status'] === 'cancelled') {
            $booking->property->update(['status' => 'available']);
        }

        return redirect()->back()
            ->with('success', 'Status booking berhasil diupdate!');
    }
}

// app/Http/Controllers/PaymentController.php
namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentController extends Controller
{
    public function __construct()
    {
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

        // Create Midtrans transaction if not exists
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
                'name' => 'Booking Fee - ' . $payment->booking->property->title,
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
            \Log::error('Midtrans Error: ' . $e->getMessage());
        }
    }

    private function getEnabledPayments($method)
    {
        $paymentMap = [
            'qris' => ['qris'],
            'gopay' => ['gopay'],
            'shopeepay' => ['shopeepay'],
            'bank_transfer' => ['bank_transfer'],
            'credit_card' => ['credit_card'],
        ];

        return $paymentMap[$method] ?? ['qris', 'gopay', 'shopeepay'];
    }

    public function callback(Request $request)
    {
        try {
            $notification = new Notification();

            $orderId = $notification->order_id;
            $statusCode = $notification->status_code;
            $grossAmount = $notification->gross_amount;
            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status ?? 'accept';

            // Find payment by midtrans order id
            $payment = Payment::where('midtrans_order_id', $orderId)->firstOrFail();

            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $payment->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                    ]);
                    $payment->booking->update(['status' => 'confirmed']);
                }
            } elseif ($transactionStatus == 'settlement') {
                $payment->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
                $payment->booking->update(['status' => 'confirmed']);
            } elseif ($transactionStatus == 'pending') {
                $payment->update(['status' => 'pending']);
            } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                $payment->update(['status' => 'failed']);
                $payment->booking->update(['status' => 'cancelled']);
                $payment->booking->property->update(['status' => 'available']);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Payment Callback Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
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
        $payment = Payment::findOrFail($uuid);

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

// app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $totalProperties = Property::count();
        $availableProperties = Property::where('status', 'available')->count();
        $totalBookings = Booking::count();
        $pendingPayments = Payment::where('status', 'pending')->count();
        $totalRevenue = Payment::where('status', 'paid')->sum('amount');

        $recentBookings = Booking::with(['user', 'property', 'payment'])
            ->latest()
            ->limit(5)
            ->get();

        $recentPayments = Payment::with(['booking.user', 'booking.property'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProperties',
            'availableProperties',
            'totalBookings',
            'pendingPayments',
            'totalRevenue',
            'recentBookings',
            'recentPayments'
        ));
    }

    public function userDashboard()
    {
        $user = Auth::user();
        $bookings = Booking::with(['property', 'payment'])
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $totalBookings = Booking::where('user_id', $user->id)->count();
        $activeBookings = Booking::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        return view('user.dashboard', compact('bookings', 'totalBookings', 'activeBookings'));
    }
}
