@extends('layouts.app')

@section('title', 'HM Collection - Home')

@section('content')
<div style="text-align: center; padding: 4rem 2rem; color: white;">
    <h1 style="font-size: 3.5rem; font-weight: 700; margin-bottom: 1rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
        Welcome to HM Collection
    </h1>
    <p style="font-size: 1.5rem; margin-bottom: 3rem; opacity: 0.95;">
        Discover Our Exquisite Watch Collection
    </p>
    <a href="{{ route('login') }}" class="btn btn-primary" style="font-size: 1.25rem; padding: 1rem 3rem;">
        Get Started
    </a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 4rem;">
    <div class="card">
        <h2 style="color: #667eea; margin-bottom: 1rem;">Premium Quality</h2>
        <p>Handcrafted watches with attention to detail and premium materials.</p>
    </div>
    <div class="card">
        <h2 style="color: #667eea; margin-bottom: 1rem;">Luxury Collection</h2>
        <p>Explore our curated selection of luxury timepieces from renowned brands.</p>
    </div>
    <div class="card">
        <h2 style="color: #667eea; margin-bottom: 1rem;">Authentic Products</h2>
        <p>All our watches are 100% authentic with official warranty certificates.</p>
    </div>
</div>
@endsection
