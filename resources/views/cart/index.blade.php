@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 2rem;">
    <h1>購物車</h1>
    
    @if(session('cart'))
        <table class="cart-table mt-4">
            <thead>
                <tr>
                    <th>商品</th>
                    <th>價格</th>
                    <th>數量</th>
                    <th>小計</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0 @endphp
                @foreach(session('cart') as $id => $details)
                    @php $total += $details['price'] * $details['quantity'] @endphp
                    <tr>
                        <td>
                            <div class="flex items-center">
                                <img src="{{ $details['image'] }}" class="cart-img" style="margin-right: 1rem;">
                                <span>{{ $details['name'] }}</span>
                            </div>
                        </td>
                        <td>${{ number_format($details['price']) }}</td>
                        <td>{{ $details['quantity'] }}</td>
                        <td>${{ number_format($details['price'] * $details['quantity']) }}</td>
                        <td>
                            {{-- Ideally Use Form DELETE method --}}
                             <a href="#" style="color: var(--danger)">移除</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="flex justify-between items-center mt-4">
            <h3>總金額: ${{ number_format($total) }}</h3>
            <form action="{{ route('checkout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">結帳</button>
            </form>
        </div>
    @else
        <div class="text-center" style="padding: 4rem;">
            <h2>您的購物車是空的！</h2>
            <a href="{{ url('/') }}" class="btn btn-primary mt-4">繼續購物</a>
        </div>
    @endif
</div>
@endsection
