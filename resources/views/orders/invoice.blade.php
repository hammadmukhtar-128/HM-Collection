@extends('layouts.app')

@section('title', 'Invoice - HM Collection')

@section('content')
<div style="margin-bottom: 2rem;">
    <h1 style="color: white; font-size: 2.5rem; margin-bottom: 0.5rem;">Order Invoice</h1>
    <p style="color: rgba(255,255,255,0.9);">Order Number: {{ $order->order_number }}</p>
</div>

<div class="card" style="max-width: 900px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 2px solid #e0e0e0;">
        <div>
            <h2 style="color: #667eea; margin-bottom: 0.5rem;">HM Collection</h2>
            <p style="color: #666; margin: 0;">Luxury Watches</p>
        </div>
        <div style="text-align: right;">
            <h3 style="color: #333; margin-bottom: 0.5rem;">Invoice</h3>
            <p style="color: #666; margin: 0;">Order #: {{ $order->order_number }}</p>
            <p style="color: #666; margin: 0;">Date: {{ $order->created_at->format('M d, Y') }}</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
        <div>
            <h3 style="color: #667eea; margin-bottom: 1rem;">Bill To:</h3>
            <p style="color: #333; font-weight: 600; margin-bottom: 0.5rem;">{{ $order->shipping_name }}</p>
            <p style="color: #666; margin-bottom: 0.25rem;">{{ $order->shipping_address }}</p>
            <p style="color: #666; margin-bottom: 0.25rem;">{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
            <p style="color: #666;">Phone: {{ $order->shipping_phone }}</p>
        </div>
        <div>
            <h3 style="color: #667eea; margin-bottom: 1rem;">Shipping To:</h3>
            <p style="color: #333; font-weight: 600; margin-bottom: 0.5rem;">{{ $order->shipping_name }}</p>
            <p style="color: #666; margin-bottom: 0.25rem;">{{ $order->shipping_address }}</p>
            <p style="color: #666; margin-bottom: 0.25rem;">{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
            <p style="color: #666;">Phone: {{ $order->shipping_phone }}</p>
        </div>
    </div>

    @if($cart && $cart->items->count() > 0)
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 2rem;">
            <thead>
                <tr style="background: #f8f9fa;">
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e0e0e0;">Item</th>
                    <th style="padding: 1rem; text-align: center; border-bottom: 2px solid #e0e0e0;">Quantity</th>
                    <th style="padding: 1rem; text-align: right; border-bottom: 2px solid #e0e0e0;">Price</th>
                    <th style="padding: 1rem; text-align: right; border-bottom: 2px solid #e0e0e0;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart->items as $item)
                    <tr>
                        <td style="padding: 1rem; border-bottom: 1px solid #e0e0e0;">
                            <strong style="color: #333;">{{ $item->watch->name }}</strong><br>
                            <span style="color: #666; font-size: 0.875rem;">{{ $item->watch->brand }}</span>
                        </td>
                        <td style="padding: 1rem; text-align: center; border-bottom: 1px solid #e0e0e0;">{{ $item->quantity }}</td>
                        <td style="padding: 1rem; text-align: right; border-bottom: 1px solid #e0e0e0;">Rs. {{ number_format($item->price, 2) }}</td>
                        <td style="padding: 1rem; text-align: right; border-bottom: 1px solid #e0e0e0;">Rs. {{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div style="display: flex; justify-content: flex-end; margin-bottom: 2rem;">
        <div style="width: 300px;">
            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #e0e0e0;">
                <span style="color: #666;">Subtotal:</span>
                <span style="font-weight: 600;">Rs. {{ number_format($order->total_amount, 2) }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #e0e0e0;">
                <span style="color: #666;">Shipping:</span>
                <span style="font-weight: 600;">Free</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 1rem 0; margin-top: 0.5rem; border-top: 2px solid #667eea;">
                <span style="font-weight: 700; font-size: 1.25rem; color: #333;">Total:</span>
                <span style="font-weight: 700; font-size: 1.25rem; color: #667eea;">Rs. {{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>
    </div>

    <div style="text-align: center; padding-top: 2rem; border-top: 2px solid #e0e0e0;">
        <p style="color: #666; margin-bottom: 1rem;">Thank you for your purchase!</p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <a href="{{ route('orders.download-invoice', $order->id) }}" class="btn btn-primary">Download Invoice PDF</a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline">Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
