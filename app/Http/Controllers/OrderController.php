<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Transaction as MidtransTransaction;

class OrderController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = config('services.midtrans.is_sanitized');
        Config::$is3ds = config('services.midtrans.is_3ds');
    }

    public function index(Request $request)
    {
        if (auth()->user()->role === 'admin') {
            $orders = Transaction::with('user')->latest()->paginate(10);
            return view('admin.orders.index', compact('orders'));
        }

        $orders = Transaction::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
            
        return view('pages.orders.index', compact('orders'));
    }

    public function show(Request $request, $id)
    {
        $query = Transaction::with(['details.specification.product', 'user']);
        
        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $order = $query->findOrFail($id);

        // Jika status masih pending, coba sinkronisasi dengan Midtrans
        if ($order->status == 'pending') {
            try {
                $status = MidtransTransaction::status($order->order_code);
                
                if ($status->transaction_status == 'settlement' || $status->transaction_status == 'capture') {
                    $order->update(['status' => 'paid']);
                } else if (in_array($status->transaction_status, ['deny', 'expire', 'cancel'])) {
                    $order->update(['status' => 'failed']);
                }
            } catch (\Exception $e) {
                // Abaikan jika order belum ada di Midtrans (belum diklik bayar sama sekali)
            }
        }
            
        return view('pages.orders.show', compact('order'));
    }
}
