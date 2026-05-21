@extends('layouts.app')

@section('title', 'Dashboard - HM Collection')

@section('content')
<div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 style="color: white; font-size: 2.5rem; margin-bottom: 0.5rem;">Watch Collection</h1>
        <p style="color: rgba(255,255,255,0.9);">Browse our exquisite collection of luxury watches</p>
    </div>
    <a href="{{ route('cart.index') }}" class="btn btn-primary" style="position: relative;">
        🛒 Cart
        @if(isset($globalCartItemCount) && $globalCartItemCount > 0)
            <span style="position: absolute; top: -8px; right: -8px; background: #e74c3c; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold;">{{ $globalCartItemCount }}</span>
        @endif
    </a>
</div>

@if($watches->count() > 0)
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;">
        @foreach($watches as $watch)
            <div class="card" style="overflow: hidden; transition: transform 0.3s; position: relative;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="width: 100%; height: 300px; overflow: hidden; background: #f5f5f5; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; border-radius: 0.5rem;">
                    @if(file_exists(public_path('images/' . $watch->image)))
                        <img src="{{ asset('images/' . $watch->image) }}" alt="{{ $watch->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <div style="color: #999; text-align: center;">No Image Available</div>
                    @endif
                </div>
                <h3 style="color: #667eea; margin-bottom: 0.5rem; font-size: 1.25rem;">{{ $watch->name }}</h3>
                <p style="color: #666; margin-bottom: 0.5rem; font-weight: 500;">{{ $watch->brand }}</p>
                <p style="color: #333; margin-bottom: 1rem; font-size: 0.9rem; line-height: 1.5;">{{ \Illuminate\Support\Str::limit($watch->description, 100) }}</p>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span style="font-size: 1.5rem; font-weight: 700; color: #667eea;">Rs. {{ number_format($watch->price, 2) }}</span>
                </div>
                <div style="display: flex; gap: 0.5rem; flex-direction: column;">
                    <form action="{{ route('cart.add', $watch->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline" style="width: 100%;">Add to Cart</button>
                    </form>
                    <a href="{{ route('checkout', ['watch_id' => $watch->id]) }}" class="btn btn-primary" style="width: 100%; text-align: center; text-decoration: none; display: block;">Buy Now</a>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="card" style="text-align: center; padding: 3rem;">
        <h2 style="color: #667eea; margin-bottom: 1rem;">No Watches Available</h2>
        <p style="color: #666;">Check back later for our latest collection.</p>
    </div>
@endif
@endsection
