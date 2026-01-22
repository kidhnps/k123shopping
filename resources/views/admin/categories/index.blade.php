@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 2rem;">
    <div class="flex justify-between items-center mb-4">
        <h1>分類管理</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">新增分類</a>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            {{ session('error') }}
        </div>
    @endif

    <div style="background: white; border-radius: 0.5rem; box-shadow: var(--shadow); overflow: hidden; max-width: 800px;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <tr>
                    <th style="padding: 1rem; text-align: left;">ID</th>
                    <th style="padding: 1rem; text-align: left;">分類名稱</th>
                    <th style="padding: 1rem; text-align: left;">商品數量</th>
                    <th style="padding: 1rem; text-align: left;">操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 1rem;">{{ $category->id }}</td>
                    <td style="padding: 1rem;">{{ $category->name }}</td>
                    <td style="padding: 1rem;">{{ $category->products_count }}</td>
                    <td style="padding: 1rem;">
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.875rem; margin-right: 0.5rem;">編輯</a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('確定要刪除此分類嗎？');">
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

    <div class="text-center mt-4">
        <a href="{{ route('admin.products.index') }}" style="color: var(--gray);">返回商品管理</a>
    </div>
</div>
@endsection
