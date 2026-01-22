@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 2rem;">
    <div class="auth-card" style="max-width: 800px;">
        <h2 class="text-center mb-4">編輯商品</h2>
        
        <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-2" style="grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <div class="form-group">
                        <label class="form-label">商品名稱</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                        @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">選擇分類 <a href="{{ route('admin.categories.create') }}" style="font-size: 0.8rem; color: var(--primary); margin-left: 0.5rem;">[+ 新增分類]</a></label>
                        <select name="category_id" class="form-control" required>
                            <option value="">請選擇</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">售價</label>
                        <input type="number" name="price" class="form-control" value="{{ old('price', (int)$product->price) }}" required min="0">
                        @error('price') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">庫存數量</label>
                        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required min="0">
                        @error('stock') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <div class="form-group">
                        <label class="form-label">商品圖片 (不修改請留空)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        @if($product->image)
                            <div class="mt-2">
                                <span style="font-size: 0.8rem; color: #666;">目前圖片:</span>
                                <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" style="height: 100px; margin-top: 5px; border-radius: 4px;">
                            </div>
                        @endif
                        @error('image') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">商品狀況</label>
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                            <input type="checkbox" name="status" id="status" value="1" {{ old('status', $product->status) ? 'checked' : '' }} style="width: auto;">
                            <label for="status">上架販售中</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">商品描述</label>
                <textarea name="description" class="form-control" rows="5" required>{{ old('description', $product->description) }}</textarea>
                @error('description') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">確認更新</button>
            
            <div class="text-center mt-4">
                <a href="{{ route('admin.products.index') }}" style="color: var(--gray);">取消返回</a>
            </div>
        </form>
    </div>
</div>
@endsection
