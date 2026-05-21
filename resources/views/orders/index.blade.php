@extends('layouts.app')

@section('title', 'My Orders - HM Collection')

@section('content')
<div class="card" style="margin-bottom: 2rem;">
    <h1 style="color: #667eea; margin-bottom: 1.5rem; font-size: 2rem;">My Orders</h1>

    @if($orders->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            @foreach($orders as $order)
                <div style="border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 1.5rem; background: #f8fafc;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; flex-wrap: wrap; gap: 1rem;">
                        <div>
                            <h3 style="color: #333; margin-bottom: 0.25rem;">Order #{{ $order->order_number }}</h3>
                            <p style="color: #64748b; font-size: 0.875rem;">Placed on {{ $order->created_at->format('M d, Y H:i') }}</p>
                        </div>
                        <div style="text-align: right;">
                            <span style="font-size: 1.25rem; font-weight: 700; color: #667eea;">Rs. {{ number_format($order->total_amount, 2) }}</span>
                            <div style="margin-top: 0.5rem;">
                                <a href="{{ route('orders.invoice', $order->id) }}" class="btn btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">View Invoice</a>
                            </div>
                        </div>
                    </div>

                    <div style="border-top: 1px solid #e2e8f0; padding-top: 1rem;">
                        <h4 style="color: #475569; margin-bottom: 0.5rem; font-size: 1rem;">Tracking Information</h4>
                        @if($order->tracking_number)
                            <p style="color: #333; font-weight: 500;">Tracking Number: <span style="color: #4f46e5;">{{ $order->tracking_number }}</span></p>
                        @else
                            <p style="color: #e74c3c; font-weight: 500; font-style: italic;">
                                You will see your tracking number of the product when approved by admin.
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 2rem;">
            <p style="color: #64748b; font-size: 1.1rem; margin-bottom: 1.5rem;">You haven't placed any orders yet.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Start Shopping</a>
        </div>
    @endif
</div>
@endsection
