@extends('layouts.app')

@section('title', $watch->name . ' – HM Collection')

@section('styles')
<style>
    body { background: #f1f4f9; }

    .breadcrumb { display: flex; gap: 0.5rem; align-items: center; color: #64748b; font-size: 0.875rem; margin-bottom: 2rem; flex-wrap: wrap; }
    .breadcrumb a { color: #667eea; text-decoration: none; }
    .breadcrumb a:hover { text-decoration: underline; }
    .breadcrumb-sep { color: #cbd5e1; }

    .product-layout {
        display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;
        background: white; border-radius: 24px; overflow: hidden;
        box-shadow: 0 4px 30px rgba(0,0,0,0.08); margin-bottom: 3rem;
    }
    @media(max-width: 768px) { .product-layout { grid-template-columns: 1fr; } }

    .product-image-side {
        background: linear-gradient(135deg, #e0e7ff, #f0f4ff);
        display: flex; align-items: center; justify-content: center;
        min-height: 450px; padding: 2rem;
    }
    .product-image-side img { max-width: 100%; max-height: 400px; object-fit: contain; border-radius: 12px; }
    .product-image-placeholder { font-size: 8rem; }

    .product-info { padding: 3rem 2.5rem; }
    .product-brand { font-size: 0.8rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #667eea; margin-bottom: 0.75rem; }
    .product-name  { font-size: 2rem; font-weight: 800; color: #0f172a; margin-bottom: 1rem; line-height: 1.2; }
    .product-price { font-size: 2.5rem; font-weight: 800; background: linear-gradient(135deg,#667eea,#764ba2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 1.5rem; }
    .product-desc  { font-size: 0.95rem; color: #475569; line-height: 1.8; margin-bottom: 2rem; }

    .product-meta { display: flex; gap: 1.5rem; margin-bottom: 2rem; flex-wrap: wrap; }
    .meta-item { background: #f8fafc; border-radius: 10px; padding: 0.75rem 1.25rem; }
    .meta-label { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; }
    .meta-value { font-size: 0.95rem; font-weight: 700; color: #1e293b; margin-top: 0.2rem; }

    .btn-add-cart {
        width: 100%; padding: 1rem; background: linear-gradient(135deg,#667eea,#764ba2);
        color: white; border: none; border-radius: 14px; font-size: 1.05rem;
        font-weight: 700; cursor: pointer; font-family: 'Inter',sans-serif;
        transition: all 0.25s; margin-bottom: 0.75rem;
    }
    .btn-add-cart:hover { transform: translateY(-2px); box-shadow: 0 12px 30px rgba(102,126,234,0.4); }
    .btn-buy-now {
        width: 100%; padding: 1rem; background: white; color: #667eea;
        border: 2px solid #667eea; border-radius: 14px; font-size: 1.05rem;
        font-weight: 700; cursor: pointer; font-family: 'Inter',sans-serif;
        transition: all 0.25s; text-decoration: none; display: block; text-align: center;
    }
    .btn-buy-now:hover { background: #f0f0ff; }
    .btn-login-prompt {
        width: 100%; padding: 1rem; background: #f8fafc;
        border: 2px solid #e2e8f0; border-radius: 14px; color: #64748b;
        font-size: 1rem; font-weight: 600; cursor: pointer; text-align: center;
        text-decoration: none; display: block; transition: all 0.25s;
    }
    .btn-login-prompt:hover { border-color: #667eea; color: #667eea; }

    .trust-row { display: flex; gap: 1rem; margin-top: 1.5rem; flex-wrap: wrap; }
    .trust-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; color: #64748b; }

    .gallery-thumbnails { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0.75rem; margin-top: 1.25rem; }
    .thumbnail-button {
        border: 2px solid transparent; border-radius: 16px; overflow: hidden;
        background: white; cursor: pointer; padding: 0;
        transition: border-color 0.2s, transform 0.2s;
    }
    .thumbnail-button.active, .thumbnail-button:hover { border-color: #667eea; transform: translateY(-2px); }
    .thumbnail-button img { width: 100%; height: 90px; object-fit: cover; display: block; }

    .quantity-selector { display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; }
    .quantity-input {
        width: 72px; padding: 0.8rem 1rem; border-radius: 14px; border: 2px solid #e5e7eb;
        text-align: center; font-size: 1rem; font-weight: 700;
    }
    .quantity-button {
        width: 42px; height: 42px; border-radius: 14px; border: 1px solid #cbd5e1;
        background: white; cursor: pointer; font-size: 1.1rem; color: #475569;
    }

    .product-review-section { display: grid; grid-template-columns: 1fr 360px; gap: 2rem; margin-bottom: 3rem; }
    @media(max-width: 960px) { .product-review-section { grid-template-columns: 1fr; } }
    .review-box { background: white; border-radius: 24px; padding: 2rem; box-shadow: 0 4px 30px rgba(0,0,0,0.06); }
    .review-header { display: flex; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; align-items: center; }
    .review-title { font-size: 1.25rem; font-weight: 800; color: #0f172a; }
    .rating-badge { padding: 0.5rem 0.9rem; border-radius: 9999px; background: #eff6ff; color: #1d4ed8; font-weight: 700; }
    .review-form .form-label { margin-bottom: 0.5rem; color: #334155; }
    .review-form textarea { min-height: 140px; resize: vertical; }
    .review-submit { display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; }

    .review-list { display: grid; gap: 1rem; }
    .review-item { background: white; border-radius: 20px; padding: 1.5rem; box-shadow: 0 2px 20px rgba(0,0,0,0.05); }
    .review-author { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 0.8rem; margin-bottom: 0.75rem; align-items: center; }
    .review-author strong { font-size: 1rem; color: #0f172a; }
    .review-meta { color: #64748b; font-size: 0.9rem; }
    .review-stars { color: #f59e0b; margin-right: 0.35rem; }
    .review-cta { display: flex; gap: 0.5rem; margin-top: 1rem; flex-wrap: wrap; }
    .review-action { border: 1px solid #e2e8f0; border-radius: 12px; padding: 0.65rem 1rem; color: #475569; background: #f8fafc; cursor: pointer; text-decoration: none; }
    .review-action:hover { background: #eef2ff; border-color: #c7d2fe; }

    .related-section { margin-top: 3rem; }
    .section-title { font-size: 1.5rem; font-weight: 800; color: #1e293b; margin-bottom: 1.5rem; }
    .related-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.5rem; }

    .related-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: all 0.3s; }
    .related-card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    .related-card a { text-decoration: none; }
    .related-card img { width: 100%; height: 160px; object-fit: cover; background: #f0f4ff; }
    .related-card-placeholder { width: 100%; height: 160px; background: linear-gradient(135deg,#e0e7ff,#f0f4ff); display: flex; align-items: center; justify-content: center; font-size: 3rem; }
    .related-body { padding: 1rem; }
    .related-brand { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #667eea; }
    .related-name  { font-size: 0.9rem; font-weight: 700; color: #1e293b; margin: 0.2rem 0; }
    .related-price { font-size: 1rem; font-weight: 800; color: #667eea; }
</style>
@endsection

@section('content')

{{-- Breadcrumb --}}
<div class="breadcrumb">
    <a href="{{ route('home') }}">Home</a>
    <span class="breadcrumb-sep">›</span>
    <a href="{{ route('home', ['brand' => $watch->brand]) }}">{{ $watch->brand }}</a>
    <span class="breadcrumb-sep">›</span>
    <span style="color:#1e293b;font-weight:600;">{{ $watch->name }}</span>
</div>

{{-- Product Layout --}}
<div class="product-layout">
    {{-- Image --}}
    <div class="product-image-side">
        @if(file_exists(public_path('images/' . $watch->image)))
            <div style="width:100%;">
                <img id="mainProductImage" src="{{ asset('images/' . $watch->image) }}" alt="{{ $watch->name }}">
                <div class="gallery-thumbnails">
                    @for($i = 0; $i < 4; $i++)
                        <button type="button" class="thumbnail-button{{ $i === 0 ? ' active' : '' }}" data-src="{{ asset('images/' . $watch->image) }}">
                            <img src="{{ asset('images/' . $watch->image) }}" alt="Thumbnail {{ $i + 1 }}">
                        </button>
                    @endfor
                </div>
            </div>
        @else
            <div class="product-image-placeholder">⌚</div>
        @endif
    </div>

    {{-- Info --}}
    <div class="product-info">
        <div class="product-brand">{{ $watch->category ?? $watch->brand }}</div>
        <h1 class="product-name">{{ $watch->name }}</h1>
        <div class="product-price">Rs. {{ number_format($watch->price, 0) }}</div>
        <p class="product-desc">{{ $watch->description }}</p>

        <div class="product-meta">
            <div class="meta-item">
                <div class="meta-label">Category</div>
                <div class="meta-value">{{ $watch->category ?? 'Classic' }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Stock</div>
                <div class="meta-value" style="color: {{ $watch->stock > 0 ? '#16a34a' : '#dc2626' }};">
                    {{ $watch->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                </div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Rating</div>
                <div class="meta-value">{{ $averageRating > 0 ? $averageRating : 'No reviews yet' }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Reviews</div>
                <div class="meta-value">{{ $watch->reviews_count }} {{ Str::plural('review', $watch->reviews_count) }}</div>
            </div>
        </div>

        @auth
            <form method="POST" action="{{ route('cart.add', $watch->id) }}" id="productCartForm" style="margin-bottom:0.75rem;">
                @csrf
                <label class="form-label" for="quantityInput">Quantity</label>
                <div class="quantity-selector">
                    <button type="button" class="quantity-button" id="quantityDecrease">−</button>
                    <input id="quantityInput" type="number" name="quantity" min="1" max="{{ max($watch->stock, 1) }}" value="1" class="quantity-input">
                    <button type="button" class="quantity-button" id="quantityIncrease">+</button>
                </div>
                <button type="submit" class="btn-add-cart"{{ $watch->stock <= 0 ? ' disabled' : '' }}>🛒 Add to Cart</button>
            </form>
            <a href="{{ route('checkout') }}?watch_id={{ $watch->id }}" id="buyNowButton" class="btn-buy-now{{ $watch->stock <= 0 ? ' disabled' : '' }}" style="pointer-events: {{ $watch->stock > 0 ? 'auto' : 'none' }};">⚡ Buy Now</a>
        @else
            <a href="{{ route('login') }}" class="btn-add-cart" style="text-decoration:none;display:block;text-align:center;margin-bottom:0.75rem;">Login to Purchase</a>
            <a href="{{ route('register') }}" class="btn-login-prompt">Create Account</a>
        @endauth

        <div class="trust-row">
            <span class="trust-item">✅ 100% Authentic</span>
            <span class="trust-item">🚚 Free Delivery</span>
            <span class="trust-item">🔒 Secure Checkout</span>
            <span class="trust-item">↩ Easy Returns</span>
        </div>
    </div>
</div>

{{-- Reviews --}}
<div class="product-review-section">
    <div>
        <div class="review-box">
            <div class="review-header">
                <div>
                    <div class="review-title">Customer Reviews</div>
                    <div class="review-meta">See what customers say about this product.</div>
                </div>
                <span class="rating-badge">{{ $averageRating > 0 ? $averageRating : '0.0' }} ★</span>
            </div>

            @auth
                <div class="review-form">
                    <h3 style="font-size:1rem; font-weight:700; margin-bottom:1rem;">{{ $userReview ? 'Edit Your Review' : 'Write a Review' }}</h3>
                    <form action="{{ $userReview ? route('reviews.update', $userReview->id) : route('reviews.store') }}" method="POST">
                        @csrf
                        @if($userReview)
                            @method('PUT')
                        @endif
                        <input type="hidden" name="watch_id" value="{{ $watch->id }}">

                        <span class="form-label">Rating</span>
                        <div style="display:flex; gap:0.35rem; margin-bottom:1rem;">
                            @for($star = 1; $star <= 5; $star++)
                                <label style="cursor:pointer;">
                                    <input type="radio" name="rating" value="{{ $star }}" style="display:none;" {{ old('rating', optional($userReview)->rating) == $star ? 'checked' : '' }}>
                                    <span style="font-size:1.45rem; color: {{ (old('rating', optional($userReview)->rating) >= $star) ? '#f59e0b' : '#cbd5e1' }};">★</span>
                                </label>
                            @endfor
                        </div>

                        <label class="form-label" for="reviewComment">Comment</label>
                        <textarea id="reviewComment" name="comment" class="form-control" placeholder="Share your thoughts" required>{{ old('comment', optional($userReview)->comment) }}</textarea>

                        <div class="review-submit">
                            <button type="submit" class="btn-add-cart">{{ $userReview ? 'Update Review' : 'Submit Review' }}</button>
                        </div>
                    </form>
                    @if($userReview)
                        <form action="{{ route('reviews.destroy', $userReview->id) }}" method="POST" style="display:inline-block; margin-top: 0.75rem;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="review-action" style="background:#fee2e2;color:#b91c1c;border-color:#fecaca;">Delete Review</button>
                        </form>
                    @endif
                </div>
            @else
                <div class="review-form">
                    <p class="review-meta">Please <a href="{{ route('login') }}" style="color:#2563eb; text-decoration:underline;">login</a> to leave a review.</p>
                </div>
            @endauth
        </div>
    </div>

    <div>
        <div class="review-list">
            @forelse($watch->reviews->sortByDesc('created_at') as $review)
                <div class="review-item">
                    <div class="review-author">
                        <strong>{{ $review->user->name }}</strong>
                        <span class="review-meta">{{ $review->created_at->format('M d, Y') }}</span>
                    </div>
                    <div style="margin-bottom:0.75rem;">
                        @for($star = 1; $star <= 5; $star++)
                            <span class="review-stars" style="color: {{ $star <= $review->rating ? '#f59e0b' : '#e2e8f0' }};">★</span>
                        @endfor
                    </div>
                    <p style="color:#475569; line-height:1.75;">{{ $review->comment }}</p>
                    @if(auth()->check() && auth()->id() === $review->user_id)
                        <div class="review-cta">
                            <span class="review-action">Your Review</span>
                        </div>
                    @endif
                </div>
            @empty
                <div class="review-item">
                    <p style="color:#64748b;">No reviews yet. Be the first to review this product.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Related Watches --}}
@if($related->count())
<div class="related-section">
    <h2 class="section-title">More from {{ $watch->brand }}</h2>
    <div class="related-grid">
        @foreach($related as $r)
        <div class="related-card">
            <a href="{{ route('product.show', $r->id) }}">
                @if(file_exists(public_path('images/' . $r->image)))
                    <img src="{{ asset('images/' . $r->image) }}" alt="{{ $r->name }}">
                @else
                    <div class="related-card-placeholder">⌚</div>
                @endif
                <div class="related-body">
                    <div class="related-brand">{{ $r->brand }}</div>
                    <div class="related-name">{{ $r->name }}</div>
                    <div class="related-price">Rs. {{ number_format($r->price, 0) }}</div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endif

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const thumbnails = document.querySelectorAll('.thumbnail-button');
        const mainImage = document.getElementById('mainProductImage');
        const quantityInput = document.getElementById('quantityInput');
        const quantityDecrease = document.getElementById('quantityDecrease');
        const quantityIncrease = document.getElementById('quantityIncrease');
        const buyNowButton = document.getElementById('buyNowButton');

        thumbnails.forEach(function (button) {
            button.addEventListener('click', function () {
                thumbnails.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                if (mainImage && button.dataset.src) {
                    mainImage.src = button.dataset.src;
                }
            });
        });

        if (quantityDecrease && quantityInput) {
            quantityDecrease.addEventListener('click', function () {
                const current = Number(quantityInput.value || 1);
                if (current > 1) {
                    quantityInput.value = current - 1;
                }
            });
        }

        if (quantityIncrease && quantityInput) {
            quantityIncrease.addEventListener('click', function () {
                const current = Number(quantityInput.value || 1);
                const max = Number(quantityInput.max || 1);
                if (current < max) {
                    quantityInput.value = current + 1;
                }
            });
        }

        if (buyNowButton && quantityInput) {
            buyNowButton.addEventListener('click', function (event) {
                event.preventDefault();
                const baseUrl = this.href.split('?')[0];
                const quantity = Number(quantityInput.value || 1);
                window.location.href = `${baseUrl}?watch_id={{ $watch->id }}&quantity=${quantity}`;
            });
        }

        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function () {
                const submitButton = form.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.textContent = 'Processing...';
                }
            });
        });
    });
</script>
@endsection
