@extends('layouts.app')

@section('title', 'Checkout - HM Collection')

@section('content')
<div style="margin-bottom: 2rem;">
    <h1 style="color: white; font-size: 2.5rem; margin-bottom: 0.5rem;">Checkout</h1>
    <p style="color: rgba(255,255,255,0.9);">Please provide your shipping information</p>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <div class="card">
        <h2 style="color: #667eea; margin-bottom: 1.5rem; font-size: 1.5rem;">Shipping Address</h2>
        
        <form method="POST" action="{{ route('orders.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="shipping_name">Full Name *</label>
                <input 
                    type="text" 
                    id="shipping_name" 
                    name="shipping_name" 
                    class="form-control @error('shipping_name') error-border @enderror" 
                    value="{{ old('shipping_name', Auth::user()->name) }}" 
                    required
                >
                @error('shipping_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="shipping_address">Address *</label>
                <textarea 
                    id="shipping_address" 
                    name="shipping_address" 
                    class="form-control @error('shipping_address') error-border @enderror" 
                    rows="3"
                    required
                >{{ old('shipping_address') }}</textarea>
                @error('shipping_address')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="shipping_city">City *</label>
                    <input 
                        type="text" 
                        id="shipping_city" 
                        name="shipping_city" 
                        class="form-control @error('shipping_city') error-border @enderror" 
                        value="{{ old('shipping_city') }}" 
                        required
                    >
                    @error('shipping_city')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="shipping_state">State *</label>
                    <input 
                        type="text" 
                        id="shipping_state" 
                        name="shipping_state" 
                        class="form-control @error('shipping_state') error-border @enderror" 
                        value="{{ old('shipping_state') }}" 
                        required
                    >
                    @error('shipping_state')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="shipping_zip">Zip Code *</label>
                    <input 
                        type="text" 
                        id="shipping_zip" 
                        name="shipping_zip" 
                        class="form-control @error('shipping_zip') error-border @enderror" 
                        value="{{ old('shipping_zip') }}" 
                        required
                    >
                    @error('shipping_zip')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="shipping_phone">Phone Number *</label>
                    <input 
                        type="text" 
                        id="shipping_phone" 
                        name="shipping_phone" 
                        class="form-control @error('shipping_phone') error-border @enderror" 
                        value="{{ old('shipping_phone') }}" 
                        required
                    >
                    @error('shipping_phone')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                Place Order
            </button>
        </form>
    </div>

    <div class="card">
        <h2 style="color: #667eea; margin-bottom: 1rem; font-size: 1.5rem;">Order Summary</h2>
        
        <div style="max-height: 400px; overflow-y: auto; margin-bottom: 1rem;">
            @foreach($cart->items as $item)
                <div style="display: flex; gap: 1rem; padding: 1rem 0; border-bottom: 1px solid #e0e0e0;">
                    <div style="width: 60px; height: 60px; overflow: hidden; border-radius: 0.25rem; background: #f5f5f5; flex-shrink: 0;">
                        @if(file_exists(public_path('images/' . $item->watch->image)))
                            <img src="{{ asset('images/' . $item->watch->image) }}" alt="{{ $item->watch->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @endif
                    </div>
                    <div style="flex: 1;">
                        <h4 style="font-size: 0.9rem; color: #333; margin-bottom: 0.25rem;">{{ $item->watch->name }}</h4>
                        <p style="font-size: 0.875rem; color: #666;">Qty: {{ $item->quantity }}</p>
                        <p style="font-size: 0.875rem; color: #667eea; font-weight: 600;">Rs. {{ number_format($item->subtotal, 2) }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="border-top: 2px solid #e0e0e0; padding-top: 1rem;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                <span style="color: #666;">Subtotal:</span>
                <span style="font-weight: 600;">Rs. {{ number_format($cart->total, 2) }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                <span style="color: #666;">Shipping:</span>
                <span style="font-weight: 600;">Free</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding-top: 1rem; border-top: 2px solid #667eea; margin-top: 1rem;">
                <span style="font-weight: 700; font-size: 1.25rem; color: #333;">Total:</span>
                <span style="font-weight: 700; font-size: 1.25rem; color: #667eea;">Rs. {{ number_format($cart->total, 2) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
