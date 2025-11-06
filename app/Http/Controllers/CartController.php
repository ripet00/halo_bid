<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Products;
use App\Models\Cart;
use App\Models\CartItem;

class CartController extends Controller
{
    public function __construct()
    {
        // require auth for cart operations
        $this->middleware('auth');
    }

    // show current user's open cart
    public function index()
    {
        $user = Auth::user();
        $cart = Cart::firstOrCreate([
            'user_id' => $user->id,
            'status' => 'open',
        ]);

        $items = $cart->items()->with('product')->get();
        $totalPrice = $items->reduce(function ($carry, $item) {
            return $carry + ($item->price * $item->quantity);
        }, 0);

        return view('cart.index', ['cart' => $items, 'totalPrice' => $totalPrice]);
    }

    public function add(Request $request, $id)
    {
        $user = Auth::user();
        $product = Products::findOrFail($id);

        $cart = Cart::firstOrCreate([
            'user_id' => $user->id,
            'status' => 'open',
        ]);

        $item = CartItem::where('cart_id', $cart->id)->where('product_id', $product->id)->first();
        if ($item) {
            $item->quantity += 1;
            $item->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->harga,
            ]);
        }

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function remove($id)
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->where('status', 'open')->first();
        if (!$cart) {
            return redirect()->route('cart.index');
        }

        $item = CartItem::where('cart_id', $cart->id)->where('product_id', $id)->first();
        if ($item) {
            $item->delete();
        }

        return redirect()->route('cart.index');
    }

    // show receipt / checkout preview
    public function checkout()
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->where('status', 'open')->first();
        if (!$cart) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }

        $items = $cart->items()->with('product')->get();
        $totalPrice = $items->reduce(function ($carry, $item) {
            return $carry + ($item->price * $item->quantity);
        }, 0);

        return view('cart.checkout', compact('items', 'totalPrice'));
    }
}
