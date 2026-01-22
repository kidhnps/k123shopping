@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 2rem;">
    <div class="flex justify-between items-center mb-4">
        <h1>商品管理</h1>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">新增商品</a>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background: white; border-radius: 0.5rem; box-shadow: var(--shadow); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <tr>
                    <th style="padding: 1rem; text-align: left;">圖片</th>
                    <th style="padding: 1rem; text-align: left;">名稱</th>
                    <th style="padding: 1rem; text-align: left;">分類</th>
                    <th style="padding: 1rem; text-align: left;">價格</th>
                    <th style="padding: 1rem; text-align: left;">庫存</th>
                    <th style="padding: 1rem; text-align: left;">狀態</th>
                    <th style="padding: 1rem; text-align: left;">操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 1rem;">
                        <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                    </td>
                    <td style="padding: 1rem;">{{ $product->name }}</td>
                    <td style="padding: 1rem;">{{ $product->category->name }}</td>
                    <td style="padding: 1rem;">${{ number_format($product->price) }}</td>
                    <td style="padding: 1rem;">{{ $product->stock }}</td>
                    <td style="padding: 1rem;">
                        <span style="padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; background: {{ $product->status ? '#d1fae5' : '#fee2e2' }}; color: {{ $product->status ? '#065f46' : '#991b1b' }}">
                            {{ $product->status ? '上架中' : '已下架' }}
                        </span>
                    </td>
                    <td style="padding: 1rem;">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.875rem; margin-right: 0.5rem;">編輯</a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('確定要刪除嗎？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">刪除</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
    
    <div class="text-center mt-4">
        <a href="{{ route('admin.dashboard') }}" style="color: var(--gray);">返回管理中心</a>
    </div>
</div>
@endsection
