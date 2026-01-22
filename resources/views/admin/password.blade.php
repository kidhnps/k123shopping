@extends('layouts.app')

@section('content')
<div class="container">
    <div class="auth-card">
        <h2 class="text-center mb-4">變更密碼</h2>
        
        <form method="POST" action="{{ route('admin.password.update') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label">目前密碼</label>
                <input type="password" name="current_password" class="form-control" required>
                @error('current_password') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">新密碼</label>
                <input type="password" name="password" class="form-control" required>
                @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">確認新密碼</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">確認變更</button>
            
            <div class="text-center mt-4">
                <a href="{{ route('admin.dashboard') }}" style="color: var(--gray);">返回管理中心</a>
            </div>
        </form>
    </div>
</div>
@endsection
