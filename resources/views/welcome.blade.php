@extends('layouts.app')

@section('content')
<div class="hero">
    <div class="container">
        <h1>歡迎來到 {{ config('app.name') }}</h1>
        <p>探索最優惠的商品，享受購物的樂趣。</p>
        <a href="#products" class="btn" style="background: white; color: var(--primary); margin-top: 1rem;">立即選購</a>
    </div>
</div>

<div class="container" id="products">
    <h2 class="mb-4">最新商品</h2>
    <div class="grid grid-cols-4">
        @foreach($products as $product)
        <div class="product-card">
            <img src="{{ $product->image ?: 'https://via.placeholder.com/300' }}" alt="{{ $product->name }}" class="product-img">
            <div class="product-body">
                <h3 class="product-title">{{ $product->name }}</h3>
                <p style="color: #666; font-size: 0.9rem;">{{ Str::limit($product->description, 50) }}</p>
                <div class="flex justify-between items-center product-action">
                    <span class="product-price">${{ number_format($product->price) }}</span>
                    @auth
                        <form action="{{ route('cart.add', $product->id) }}" method="GET">
                             <button type="submit" class="btn btn-primary">加入購物車</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline">登入購買</a>
                    @endauth
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
