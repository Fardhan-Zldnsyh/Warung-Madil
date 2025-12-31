<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        return view('pelanggan.checkout', compact('carts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|min:10',
            'telepon' => 'required|digits_between:10,15|regex:/^[0-9]+$/',
            'method_bayar' => 'required|in:COD',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'telepon.digits_between' => 'Nomor telepon harus 10–15 digit angka.',
            'telepon.regex' => 'Nomor telepon hanya boleh angka.',
            'method_bayar.required' => 'Metode pembayaran wajib dipilih.',
        ]);

        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang kosong.');
        }

        foreach ($carts as $item) {
            if ($item->product->stok < $item->quantity) {
                return redirect()->back()->with('error', 'Stok produk "' . $item->product->nama_Produk . '" tidak mencukupi!');
            }
        }

        $total = $carts->sum(fn($c) => $c->product->harga * $c->quantity);

        $order = Order::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'method_bayar' => $request->method_bayar,
            'total' => $total,
            'status' => 'menunggu',
        ]);

        foreach ($carts as $cart) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cart->product_id,
                'quantity' => $cart->quantity,
                'harga' => $cart->product->harga,
                'method_bayar' => $request->method_bayar,
            ]);

        }

        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('pelanggan.checkout')->with('success', 'Checkout berhasil!');
    }
}
