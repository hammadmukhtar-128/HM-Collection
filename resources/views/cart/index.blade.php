@extends('layouts.app')

@section('title', 'Shopping Cart - HM Collection')

@section('content')
<div style="margin-bottom: 2rem;">
    <h1 style="color: white; font-size: 2.5rem; margin-bottom: 0.5rem;">Shopping Cart</h1>
    <p style="color: rgba(255,255,255,0.9);">Review your items before checkout</p>
</div>

@if($cart->items->count() > 0)
    <div class="card" style="margin-bottom: 2rem;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e0e0e0;">
                    <th style="padding: 1rem; text-align: left;">Product</th>
                    <th style="padding: 1rem; text-align: center;">Price</th>
                    <th style="padding: 1rem; text-align: center;">Quantity</th>
                    <th style="padding: 1rem; text-align: right;">Subtotal</th>
                    <th style="padding: 1rem; text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart->items as $item)
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="width: 80px; height: 80px; overflow: hidden; border-radius: 0.5rem; background: #f5f5f5;">
                                    @if(file_exists(public_path('images/' . $item->watch->image)))
                                        <img src="{{ asset('images/' . $item->watch->image) }}" alt="{{ $item->watch->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #999; font-size: 0.75rem;">No Image</div>
                                    @endif
                                </div>
                                <div>
                                    <h3 style="color: #333; margin-bottom: 0.25rem; font-size: 1rem;">{{ $item->watch->name }}</h3>
                                    <p style="color: #666; font-size: 0.875rem;">{{ $item->watch->brand }}</p>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <span style="font-weight: 600; color: #667eea;">Rs. {{ number_format($item->price, 2) }}</span>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                @csrf
                                @method('PUT')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" style="width: 60px; padding: 0.5rem; border: 2px solid #e0e0e0; border-radius: 0.25rem; text-align: center;">
                                <button type="submit" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Update</button>
                            </form>
                        </td>
                        <td style="padding: 1rem; text-align: right;">
                            <span style="font-weight: 700; color: #333; font-size: 1.1rem;">Rs. {{ number_format($item->subtotal, 2) }}</span>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline" style="background: #fee; color: #e74c3c; border-color: #e74c3c; padding: 0.5rem 1rem; font-size: 0.875rem;">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 2rem;">
        <div>
            <form action="{{ route('cart.clear') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline" style="background: #fee; color: #e74c3c; border-color: #e74c3c;">Clear Cart</button>
            </form>
        </div>
        <div class="card">
            <h2 style="color: #667eea; margin-bottom: 1rem; font-size: 1.5rem;">Order Summary</h2>
            <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #e0e0e0;">
                <span style="color: #666;">Subtotal:</span>
                <span style="font-weight: 600;">Rs. {{ number_format($cart->total, 2) }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #e0e0e0;">
                <span style="color: #666;">Shipping:</span>
                <span style="font-weight: 600;">Free</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 1rem 0; margin-top: 1rem; border-top: 2px solid #667eea;">
                <span style="font-weight: 700; font-size: 1.25rem; color: #333;">Total:</span>
                <span style="font-weight: 700; font-size: 1.25rem; color: #667eea;">Rs. {{ number_format($cart->total, 2) }}</span>
            </div>
            <a href="{{ route('checkout') }}" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem; text-align: center;">Proceed to Checkout</a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline" style="width: 100%; margin-top: 0.5rem; text-align: center;">Continue Shopping</a>
        </div>
    </div>
@else
    <div class="card" style="text-align: center; padding: 3rem;">
        <h2 style="color: #667eea; margin-bottom: 1rem;">Your Cart is Empty</h2>
        <p style="color: #666; margin-bottom: 2rem;">Add some watches to your cart to get started!</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Browse Watches</a>
    </div>
@endif
@endsection
