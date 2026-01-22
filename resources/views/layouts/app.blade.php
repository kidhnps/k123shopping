<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-content">
            <a href="{{ url('/') }}" class="logo-container">
                <img src="{{ asset('images/logo.png') }}" alt="K123 Logo" class="logo-img">
                <span class="logo-text">k123 Shopping</span>
            </a>
            
            <div class="nav-links">
                <a href="{{ url('/') }}">首頁</a>
                <a href="{{ url('/#products') }}">商品列表</a>
                
                @guest
                    <a href="{{ route('login') }}">登入</a>
                    <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 0.25rem 0.75rem;">註冊</a>
                @else
                    <span>歡迎, {{ Auth::user()->name }}</span>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ url('/admin') }}" style="color: var(--secondary)">後台管理</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" style="background:none; border:none; cursor:pointer; color:inherit; font:inherit;">登出</button>
                    </form>
                @endguest
                
                <a href="{{ route('cart.index') }}">
                    購物車 ({{ count((array) session('cart')) }})
                </a>
            </div>
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="container mt-4">
                <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius);">{{ session('success') }}</div>
            </div>
        @endif
        
        @yield('content')
    </main>

    <footer style="background: white; padding: 2rem 0; margin-top: 4rem; border-top: 1px solid #e5e7eb;">
        <div class="container text-center text-gray">
            <div style="margin-bottom: 0.5rem;">
                <a href="https://yes.k123.tw" target="_blank" style="color: var(--primary); font-weight: 500;">Yauger 練習</a>
            </div>
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </footer>
</body>
</html>
