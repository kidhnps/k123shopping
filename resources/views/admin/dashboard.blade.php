@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 2rem;">
    <h1>後台管理中心</h1>
    <p>歡迎回來，{{ Auth::user()->name }}</p>
    
    <div class="grid grid-cols-4 mt-4">
        <div class="product-card" style="padding: 1.5rem; text-align: center;">
            <h3>帳號管理</h3>
            <p>變更您的密碼與資料</p>
            <a href="{{ route('admin.password') }}" class="btn btn-primary mt-4 btn-block">變更密碼</a>
        </div>
        
        <div class="product-card" style="padding: 1.5rem; text-align: center;">
            <h3>商品管理</h3>
            <p>上架、編輯、庫存管理</p>
            <a href="{{ route('admin.products.index') }}" class="btn btn-primary mt-4 btn-block">管理商品</a>
        </div>
        
        <div class="product-card" style="padding: 1.5rem; text-align: center;">
            <h3>分類管理</h3>
            <p>新增、編輯、刪除分類</p>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-primary mt-4 btn-block">管理分類</a>
        </div>
    </div>
</div>
@endsection
