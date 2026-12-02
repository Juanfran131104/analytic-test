<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()->with('items.product')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function checkout()
    {
        $items = Auth::user()->cartItems()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('products.index')->with('error', 'Tu carrito está vacío.');
        }

        // Paso 3 del embudo: Inicio de checkout por cada producto en el carrito
        foreach ($items as $item) {
            Analytic::track('checkout_started', $item->product_id, [
                'quantity' => $item->quantity,
            ]);
        }

        $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('orders.checkout', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $items = $user->cartItems()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('products.index');
        }

        DB::transaction(function () use ($user, $items, $request) {
            $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);

            $order = Order::create([
                'user_id' => $user->id,
                'total' => $total,
                'shipping_address' => $request->input('shipping_address'),
                'shipping_status' => 'pendiente',
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->product->price,
                ]);

                $item->product->decrement('stock', $item->quantity);

                // Paso 4 (Final) del embudo: Producto comprado
                Analytic::track('product_purchased', $item->product_id, [
                    'order_id' => $order->id,
                    'quantity' => $item->quantity,
                    'revenue' => $item->product->price * $item->quantity,
                ]);
            }

            $user->cartItems()->delete();
        });

        return redirect()->route('orders.index')->with('success', '¡Compra realizada con éxito!');
    }
}