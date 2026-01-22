@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 2rem;">
    <div class="auth-card" style="max-width: 500px;">
        <h2 class="text-center mb-4">編輯分類</h2>
        
        <form method="POST" action="{{ route('admin.categories.update', $category->id) }}">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">分類名稱</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required autofocus>
                @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">確認更新</button>
            
            <div class="text-center mt-4">
                <a href="{{ route('admin.categories.index') }}" style="color: var(--gray);">取消返回</a>
            </div>
        </form>
    </div>
</div>
@endsection
