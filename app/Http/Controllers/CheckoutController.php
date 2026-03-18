<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart; // jika pakai cart
use App\Models\CartDetail;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = config('services.midtrans.is_sanitized');
        Config::$is3ds = config('services.midtrans.is_3ds');
    }

    // halaman checkout (harus login)
    public function index()
    {
        $user = Auth::user();

        // ambil semua cart user
        $cartItems = CartDetail::whereHas('cart', function($q) use ($user){
            $q->where('user_id', $user->id);
        })->with('specification.product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        return view('pages.checkout.index', compact('cartItems'));
    }

    // simpan transaksi
    public function store(Request $request)
    {
        $user = Auth::user();

        // ambil cart user
        $cartItems = CartDetail::whereHas('cart', function($q) use ($user){
            $q->where('user_id', $user->id);
        })->with('specification')->get();

        if($cartItems->isEmpty()){
            return redirect()->back()->with('error', 'Keranjang belanja Anda kosong.');
        }

        try {
            DB::beginTransaction();

            // Persiapkan item details dan hitung total harga secara presisi untuk Midtrans
            $itemDetails = [];
            $totalPrice = 0;

            foreach ($cartItems as $item) {
                // Item Produk
                $productPrice = (int)$item->specification->harga;
                $productQty = (int)$item->quantity;
                
                // Bersihkan nama dari karakter non-alfanumerik untuk stabilitas
                $cleanName = preg_replace('/[^a-zA-Z0-9 \(\)\-]/', '', $item->specification->product->name);
                
                $itemDetails[] = [
                    'id' => 'P' . $item->product_specification_id,
                    'price' => $productPrice,
                    'quantity' => $productQty,
                    'name' => substr($cleanName, 0, 45)
                ];
                $totalPrice += ($productPrice * $productQty);

                // Item Biaya Desain (jika ada)
                if ($item->design_cost > 0) {
                    $designPrice = (int)$item->design_cost;
                    $itemDetails[] = [
                        'id' => 'D' . $item->id,
                        'price' => $designPrice,
                        'quantity' => 1,
                        'name' => 'Biaya Desain ' . $item->design_difficulty
                    ];
                    $totalPrice += $designPrice;
                }
            }

            // buat transaksi dengan order_code lebih pendek
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'order_code' => 'INV-' . time() . rand(10, 99),
                'total_price' => $totalPrice,
                'status' => 'pending'
            ]);

            // simpan detail transaksi
            foreach($cartItems as $item){
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_specification_id' => $item->product_specification_id,
                    'quantity' => $item->quantity,
                    'price' => $item->specification->harga,
                    'design_option' => $item->design_option,
                    'design_difficulty' => $item->design_difficulty,
                    'design_cost' => $item->design_cost,
                    'design_file' => $item->design_file,
                    'subtotal' => ($item->specification->harga * $item->quantity) + $item->design_cost
                ]);
            }

            // hapus cart details
            CartDetail::whereIn('id', $cartItems->pluck('id'))->delete();

            // Buat Snap Token Midtrans
            $payload = [
                'transaction_details' => [
                    'order_id' => $transaction->order_code,
                    'gross_amount' => (int) $totalPrice,
                ],
                'customer_details' => [
                    'first_name' => $user->name ?: 'Customer',
                    'email' => $user->email,
                ],
                'item_details' => $itemDetails,
            ];

            $snapToken = Snap::getSnapToken($payload);
            $transaction->update(['snap_token' => $snapToken]);

            DB::commit();

            return view('pages.checkout.payment', compact('transaction', 'snapToken'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
