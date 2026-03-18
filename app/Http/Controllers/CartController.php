<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartDetail;
use App\Models\ProductSpecification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())
            ->with(['details.specification.product'])
            ->first();

        return view('pages.user.cart', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'specification_id' => 'required|exists:product_specifications,id',
            'quantity' => 'required|integer|min:1',
            'design_option' => 'required|in:upload,tim_kami',
            'design_difficulty' => 'nullable|required_if:design_option,tim_kami|in:Simpel,Sedang,Kompleks',
            'design_file' => 'nullable|required_if:design_option,upload|file|mimes:pdf,jpg,jpeg,png|max:51200'
        ]);

        $designCost = 0;
        $designFile = null;

        if ($request->design_option === 'tim_kami') {
            $costs = [
                'Simpel' => 10000,
                'Sedang' => 25000,
                'Kompleks' => 50000,
            ];
            $designCost = $costs[$request->design_difficulty] ?? 0;
        } else {
            if ($request->hasFile('design_file')) {
                $designFile = $request->file('design_file')->store('designs', 'public');
            }
        }

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        // If it's a new file upload, we always create a new cart detail item
        // unless we want to overwrite existing ones with the same spec?
        // Usually better to create new item if design file is different.
        
        CartDetail::create([
            'cart_id' => $cart->id,
            'product_specification_id' => $request->specification_id,
            'quantity' => $request->quantity,
            'design_option' => $request->design_option,
            'design_difficulty' => $request->design_difficulty,
            'design_cost' => $designCost,
            'design_file' => $designFile
        ]);

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $detail = CartDetail::findOrFail($id);
        $detail->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Keranjang diperbarui');
    }

    public function destroy($id)
    {
        $detail = CartDetail::findOrFail($id);
        $detail->delete();

        return back()->with('success', 'Produk dihapus dari keranjang');
    }
}
