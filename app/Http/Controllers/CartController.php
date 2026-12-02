<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $items = Auth::user()->cartItems()->with('product')->get();
        $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $quantity = max(1, (int) $request->input('quantity', 1));

        $cartItem = Cart::firstOrNew([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        $cartItem->quantity = ($cartItem->exists ? $cartItem->quantity : 0) + $quantity;
        $cartItem->save();

        // Paso 2 del embudo del producto: Añadido al carrito
        Analytic::track('product_added_to_cart', $product->id, [
            'quantity' => $quantity,
            'unit_price' => $product->price,
        ]);

        return redirect()->route('cart.index')->with('success', 'Producto añadido al carrito.');
    }

    public function update(Request $request, Cart $cart)
    {
        abort_if($cart->user_id !== Auth::id(), 403);

        $quantity = (int) $request->input('quantity', 1);

        if ($quantity <= 0) {
            $cart->delete();
        } else {
            $cart->update(['quantity' => $quantity]);
        }

        return back()->with('success', 'Carrito actualizado.');
    }

    public function remove(Cart $cart)
    {
        abort_if($cart->user_id !== Auth::id(), 403);

        Analytic::track('product_removed_from_cart', $cart->product_id);
        $cart->delete();

        return back()->with('success', 'Producto eliminado del carrito.');
    }
}