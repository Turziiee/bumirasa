<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // ambil qty dari form
        $qty = $request->qty ?? 1;

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = [
                'name' => $product->product_name,
                'price' => $product->price,
                'image' => $product->image,
                'qty' => $qty,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart');

        if (isset($cart[$request->id])) {
            $cart[$request->id]['qty'] = $request->qty;
            session()->put('cart', $cart);
        }

        return back();
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart');

        unset($cart[$request->id]);

        session()->put('cart', $cart);

        return back();
    }
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (!$cart) {
            return back()->with('error', 'Keranjang kosong');
        }

        DB::beginTransaction();

        try {
            foreach ($cart as $id => $item) {
                $product = Product::findOrFail($id);

                if ($product->stock < $item['qty']) {
                    return back()->with('error', 'Stok ' . $product->product_name . ' tidak mencukupi');
                }

                $product->stock -= $item['qty'];
                $product->save();
            }

            DB::commit();

            // kosongkan cart
            session()->forget('cart');

            return redirect('/')->with('success', 'Pembelian berhasil 🎉');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan');
        }
    }
}
