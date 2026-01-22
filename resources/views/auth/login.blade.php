@extends('layouts.app')

@section('content')
<div class="container">
    <div class="auth-card">
        <h2 class="text-center mb-4">會員登入</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">電子郵件</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">密碼</label>
                <input type="password" name="password" class="form-control" required>
                @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">驗證碼</label>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="text" name="captcha" class="form-control" required style="flex: 1;">
                    <img src="{{ captcha_src('flat') }}" onclick="this.src=this.src.split('?')[0]+'?'+Math.random()" style="cursor: pointer; height: 40px; border-radius: 0.5rem;" title="點擊更換圖片">
                </div>
                @error('captcha') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">登入</button>
            <div class="text-center mt-4">
                <a href="{{ route('register') }}" style="font-size: 0.9rem; color: var(--primary);">建立新帳號</a>
            </div>
        </form>
    </div>
</div>
@endsection
