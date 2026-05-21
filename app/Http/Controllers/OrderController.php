<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return view('orders.index', compact('orders'));
    }

    public function checkout(Request $request)
    {
        // Handle Buy Now - add watch to cart temporarily
        if ($request->has('watch_id')) {
            $watch = \App\Models\Watch::findOrFail($request->watch_id);
            $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
            
            // Clear cart and add only this watch
            $cart->items()->delete();

            $quantity = max(1, min((int) $request->query('quantity', 1), $watch->stock));
            
            CartItem::create([
                'cart_id' => $cart->id,
                'watch_id' => $watch->id,
                'quantity' => $quantity,
                'price' => $watch->price,
            ]);
            
            $cart->load('items.watch');
        } else {
            $cart = Cart::where('user_id', Auth::id())
                ->with('items.watch')
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
            }
        }

        return view('orders.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $cart = Cart::where('user_id', Auth::id())
            ->with('items.watch')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string|max:255',
            'shipping_state' => 'required|string|max:255',
            'shipping_zip' => 'required|string|max:20',
            'shipping_phone' => 'required|string|max:20',
        ]);

        $order = Order::create([
            'user_id' => Auth::id(),
            'total_amount' => $cart->total,
            'shipping_name' => $request->shipping_name,
            'shipping_address' => $request->shipping_address,
            'shipping_city' => $request->shipping_city,
            'shipping_state' => $request->shipping_state,
            'shipping_zip' => $request->shipping_zip,
            'shipping_phone' => $request->shipping_phone,
            'status' => 'completed',
        ]);

        // Store order items (you might want to create an order_items table)
        // For now, we'll just clear the cart
        $cart->items()->delete();

        return redirect()->route('orders.invoice', $order->id)
            ->with('success', 'Order placed successfully!');
    }

    public function invoice($orderId)
    {
        $order = Order::with('user')->findOrFail($orderId);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Get cart items for display (you might want to create order_items table)
        $cart = Cart::where('user_id', Auth::id())->with('items.watch')->first();

        return view('orders.invoice', compact('order', 'cart'));
    }

    public function downloadInvoice($orderId)
    {
        $order = Order::with('user')->findOrFail($orderId);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $cart = Cart::where('user_id', Auth::id())->with('items.watch')->first();

        $pdf = Pdf::loadView('orders.invoice-pdf', compact('order', 'cart'));
        return $pdf->download('invoice-' . $order->order_number . '.pdf');
    }
}
