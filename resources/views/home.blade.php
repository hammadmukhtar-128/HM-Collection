@extends('layouts.app')

@section('title', 'HM Collection – Luxury Watches')

@section('styles')
<style>
    body { background: #f1f4f9; }

    /* Hero */
    .hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 24px; padding: 5rem 3rem; text-align: center;
        margin-bottom: 3rem; position: relative; overflow: hidden;
    }
    .hero::before {
        content: ''; position: absolute; top: -50%; right: -20%;
        width: 500px; height: 500px; border-radius: 50%;
        background: rgba(255,255,255,0.06); pointer-events: none;
    }
    .hero::after {
        content: ''; position: absolute; bottom: -40%; left: -10%;
        width: 400px; height: 400px; border-radius: 50%;
        background: rgba(255,255,255,0.05); pointer-events: none;
    }
    .hero h1 { font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 800; color: white; margin-bottom: 1rem; letter-spacing: -1px; }
    .hero p  { font-size: 1.2rem; color: rgba(255,255,255,0.85); margin-bottom: 2rem; }
    .hero-btns { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
    .hero-btn-solid {
        padding: 0.85rem 2.2rem; background: white; color: #667eea;
        border-radius: 12px; font-weight: 700; text-decoration: none;
        font-size: 1rem; transition: all 0.25s;
    }
    .hero-btn-solid:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(0,0,0,0.2); }
    .hero-btn-outline {
        padding: 0.85rem 2.2rem; background: transparent; color: white;
        border: 2px solid rgba(255,255,255,0.6); border-radius: 12px;
        font-weight: 600; text-decoration: none; font-size: 1rem; transition: all 0.25s;
    }
    .hero-btn-outline:hover { background: rgba(255,255,255,0.15); border-color: white; }

    /* Stats */
    .stats-bar {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 1.5rem; margin-bottom: 3rem;
    }
    .stat-card {
        background: white; border-radius: 16px; padding: 1.5rem; text-align: center;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    .stat-num  { font-size: 2rem; font-weight: 800; background: linear-gradient(135deg,#667eea,#764ba2); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
    .stat-label { font-size: 0.8rem; color: #64748b; font-weight: 500; margin-top: 0.3rem; }

    /* Filters */
    .filters-bar {
        background: white; border-radius: 16px; padding: 1.25rem 1.5rem;
        display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;
        margin-bottom: 2rem; box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    .filters-bar form { display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap; width: 100%; }
    .filter-input {
        padding: 0.55rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 10px;
        font-size: 0.875rem; font-family: 'Inter', sans-serif; color: #374151;
        transition: border-color 0.2s; flex: 1; min-width: 150px;
    }
    .filter-input:focus { outline: none; border-color: #667eea; }
    .filter-btn {
        padding: 0.55rem 1.4rem; background: linear-gradient(135deg,#667eea,#764ba2);
        color: white; border: none; border-radius: 10px; font-weight: 600;
        font-size: 0.875rem; cursor: pointer; white-space: nowrap;
    }
    .filter-btn:hover { opacity: 0.9; }
    .clear-btn { padding: 0.55rem 1rem; background: #f1f5f9; color: #64748b; border: none; border-radius: 10px; font-size: 0.875rem; cursor: pointer; text-decoration: none; }
    .clear-btn:hover { background: #e2e8f0; }

    /* Brand chips */
    .brand-chips { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 2rem; }
    .brand-chip {
        padding: 0.4rem 1rem; border-radius: 9999px; font-size: 0.82rem; font-weight: 600;
        border: 1.5px solid #e2e8f0; background: white; color: #64748b;
        text-decoration: none; transition: all 0.2s;
    }
    .brand-chip:hover, .brand-chip.active { background: #667eea; color: white; border-color: #667eea; }

    /* Product grid */
    .section-title { font-size: 1.5rem; font-weight: 800; color: #1e293b; margin-bottom: 1.5rem; }
    .watches-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.75rem; margin-bottom: 3rem;
    }

    .watch-card { background: white; border-radius: 18px; overflow: hidden; box-shadow: 0 2px 16px rgba(0,0,0,0.07); transition: all 0.3s; display: flex; flex-direction: column; }
    .watch-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(0,0,0,0.13); }
    .watch-img { width: 100%; height: 210px; object-fit: cover; background: #f8faff; }
    .watch-img-placeholder { width: 100%; height: 210px; background: linear-gradient(135deg,#e0e7ff,#f0f4ff); display: flex; align-items: center; justify-content: center; font-size: 4rem; }
    .watch-body { padding: 1.25rem; flex: 1; display: flex; flex-direction: column; }
    .watch-brand-tag { font-size: 0.7rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #667eea; }
    .watch-name  { font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0.35rem 0 0.5rem; line-height: 1.3; }
    .watch-desc  { font-size: 0.82rem; color: #64748b; margin-bottom: 1rem; line-height: 1.55; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .watch-price { font-size: 1.25rem; font-weight: 800; color: #667eea; margin-bottom: 1rem; }
    .watch-actions { display: flex; gap: 0.5rem; margin-top: auto; }
    .btn-view { flex: 1; padding: 0.6rem; border: 1.5px solid #667eea; border-radius: 10px; color: #667eea; background: transparent; font-weight: 600; font-size: 0.85rem; cursor: pointer; text-decoration: none; text-align: center; transition: all 0.2s; }
    .btn-view:hover { background: #f0f0ff; }
    .btn-cart { flex: 1; padding: 0.6rem; background: linear-gradient(135deg,#667eea,#764ba2); border: none; border-radius: 10px; color: white; font-weight: 600; font-size: 0.85rem; cursor: pointer; transition: all 0.2s; }
    .btn-cart:hover { opacity: 0.9; transform: scale(1.02); }
    .btn-login-cta { flex: 1; padding: 0.6rem; background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; color: #64748b; font-weight: 600; font-size: 0.85rem; text-decoration: none; text-align: center; transition: all 0.2s; }
    .btn-login-cta:hover { border-color: #667eea; color: #667eea; }

    /* Pagination */
    .pagination { display: flex; gap: 0.5rem; justify-content: center; flex-wrap: wrap; }
    .page-btn { padding: 0.5rem 0.85rem; border-radius: 8px; border: 1.5px solid #e2e8f0; background: white; color: #475569; font-weight: 500; text-decoration: none; font-size: 0.875rem; transition: all 0.2s; }
    .page-btn:hover, .page-btn.active { background: #667eea; color: white; border-color: #667eea; }

    /* Empty state */
    .empty-state { text-align: center; padding: 4rem 2rem; }
    .empty-state .empty-icon { font-size: 4rem; margin-bottom: 1rem; }
    .empty-state h3 { font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem; }
    .empty-state p  { color: #64748b; margin-bottom: 1.5rem; }
</style>
@endsection

@section('content')

{{-- Hero --}}
<div class="hero">
    <h1>Luxury Watches,<br>Timeless Elegance</h1>
    <p>Explore {{ $watches->total() }}+ premium timepieces from world-renowned brands</p>
    <div class="hero-btns">
        @auth
            <a href="{{ route('cart.index') }}" class="hero-btn-solid">🛒 View Cart</a>
        @else
            <a href="{{ route('register') }}" class="hero-btn-solid">Shop Now →</a>
            <a href="{{ route('login') }}" class="hero-btn-outline">Sign In</a>
        @endauth
    </div>
</div>

{{-- Stats --}}
<div class="stats-bar">
    <div class="stat-card"><div class="stat-num">{{ $watches->total() }}+</div><div class="stat-label">Watches</div></div>
    <div class="stat-card"><div class="stat-num">{{ $brands->count() }}</div><div class="stat-label">Brands</div></div>
    <div class="stat-card"><div class="stat-num">100%</div><div class="stat-label">Authentic</div></div>
    <div class="stat-card"><div class="stat-num">Free</div><div class="stat-label">Delivery</div></div>
</div>

{{-- Brand Chips --}}
<div class="brand-chips">
    <a href="{{ route('home') }}" class="brand-chip {{ !request('brand') ? 'active' : '' }}">All Brands</a>
    @foreach($brands as $brand)
        <a href="{{ route('home', array_merge(request()->query(), ['brand' => $brand])) }}"
           class="brand-chip {{ request('brand') === $brand ? 'active' : '' }}">{{ $brand }}</a>
    @endforeach
</div>

{{-- Filters --}}
<div class="filters-bar">
    <form method="GET" action="{{ route('home') }}">
        <input type="text" name="search" class="filter-input" placeholder="🔍  Search watches..." value="{{ request('search') }}">
        <select name="brand" class="filter-input" style="max-width:160px;">
            <option value="">All Brands</option>
            @foreach($brands as $brand)
                <option value="{{ $brand }}" {{ request('brand') === $brand ? 'selected' : '' }}>{{ $brand }}</option>
            @endforeach
        </select>
        <select name="sort" class="filter-input" style="max-width:160px;">
            <option value="">Sort By</option>
            <option value="price_asc"  {{ request('sort') === 'price_asc'  ? 'selected' : '' }}>Price: Low → High</option>
            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High → Low</option>
            <option value="name_asc"   {{ request('sort') === 'name_asc'   ? 'selected' : '' }}>Name A–Z</option>
        </select>
        <button type="submit" class="filter-btn">Apply Filters</button>
        <a href="{{ route('home') }}" class="clear-btn">Clear</a>
    </form>
</div>

{{-- Products --}}
<h2 class="section-title">
    @if(request('brand'))
        {{ request('brand') }} Collection
    @elseif(request('search'))
        Results for "{{ request('search') }}"
    @else
        All Watches
    @endif
    <span style="font-size:0.9rem;font-weight:500;color:#64748b;margin-left:0.75rem;">({{ $watches->total() }} items)</span>
</h2>

@if($watches->count())
<div class="watches-grid">
    @foreach($watches as $watch)
    <div class="watch-card">
        <a href="{{ route('product.show', $watch->id) }}">
            @if(file_exists(public_path('images/' . $watch->image)))
                <img src="{{ asset('images/' . $watch->image) }}" alt="{{ $watch->name }}" class="watch-img">
            @else
                <div class="watch-img-placeholder">⌚</div>
            @endif
        </a>
        <div class="watch-body">
            <span class="watch-brand-tag">{{ $watch->brand }}</span>
            <h3 class="watch-name">{{ $watch->name }}</h3>
            <p class="watch-desc">{{ $watch->description }}</p>
            <div class="watch-price">Rs. {{ number_format($watch->price, 0) }}</div>
            <div class="watch-actions">
                <a href="{{ route('product.show', $watch->id) }}" class="btn-view">View Details</a>
                @auth
                    <form method="POST" action="{{ route('cart.add', $watch->id) }}" style="flex:1;">
                        @csrf
                        <button type="submit" class="btn-cart" style="width:100%;">+ Cart</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-login-cta">Login to Buy</a>
                @endauth
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div class="pagination">
    @if($watches->onFirstPage())
        <span class="page-btn" style="opacity:0.4;">‹ Prev</span>
    @else
        <a href="{{ $watches->previousPageUrl() }}" class="page-btn">‹ Prev</a>
    @endif

    @foreach($watches->getUrlRange(max(1, $watches->currentPage()-2), min($watches->lastPage(), $watches->currentPage()+2)) as $page => $url)
        <a href="{{ $url }}" class="page-btn {{ $page == $watches->currentPage() ? 'active' : '' }}">{{ $page }}</a>
    @endforeach

    @if($watches->hasMorePages())
        <a href="{{ $watches->nextPageUrl() }}" class="page-btn">Next ›</a>
    @else
        <span class="page-btn" style="opacity:0.4;">Next ›</span>
    @endif
</div>

@else
<div class="empty-state">
    <div class="empty-icon">🔍</div>
    <h3>No watches found</h3>
    <p>Try adjusting your search or filters.</p>
    <a href="{{ route('home') }}" class="filter-btn" style="text-decoration:none;display:inline-block;padding:0.75rem 2rem;">View All Watches</a>
</div>
@endif

@endsection
