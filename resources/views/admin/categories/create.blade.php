@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 2rem;">
    <div class="auth-card" style="max-width: 500px;">
        <h2 class="text-center mb-4">新增分類</h2>
        
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label">分類名稱</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">確認新增</button>
            
            <div class="text-center mt-4">
                <a href="{{ route('admin.categories.index') }}" style="color: var(--gray);">取消返回</a>
            </div>
        </form>
    </div>
</div>
@endsection
