@extends('layouts.app')

@section('content')
<div class="container">
    <div class="auth-card">
        <h2 class="text-center mb-4">會員註冊</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label">姓名</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">電子郵件</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">密碼</label>
                <input type="password" name="password" class="form-control" required>
                @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">確認密碼</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label">驗證碼</label>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="text" name="captcha" class="form-control" required style="flex: 1;">
                    <img src="{{ captcha_src('flat') }}" onclick="this.src=this.src.split('?')[0]+'?'+Math.random()" style="cursor: pointer; height: 40px; border-radius: 0.5rem;" title="點擊更換圖片">
                </div>
                @error('captcha') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">註冊</button>
             <div class="text-center mt-4">
                <a href="{{ route('login') }}" style="font-size: 0.9rem; color: var(--primary);">已經有帳號了嗎？</a>
            </div>
        </form>
    </div>
</div>
@endsection
