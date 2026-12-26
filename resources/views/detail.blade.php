@extends('layouts.app')
@section('title', '商品詳細')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="{{ asset('js/like.js') }}"></script>

<h1 class="product-detail-title">商品詳細</h1>

    <div class="product-detail-info">
        <h4>商品名：{{ $product->product_name }}</h4>
        <h4>説明：{{ $product->description }}</h4>
        <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" class="img-fluid">
        <h4>金額：￥{{ $product->price }}</h4>
        <h4>会社：{{ $product->company?->company_name ?? '未設定' }}</h4>
    </div>

    <div class="product-detail-like">
        <button id="like-btn" class="border-0 bg-transparent" data-product-id="{{ $product->id }}">
        <i class="fas fa-heart"
            @if($product->likedBy(Auth::user()))
                style="color: red;"
            @else
                style="color: white;"
            @endif>
        </i>
        </button>
        <span id="like-count">{{ $product->likes()->count() }}</span>
    </div>

    <div class="product-detail-buttons">
        <form action="{{ route('cart.add', $product->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">カートに追加</button>
        </form>

        <a href="{{ route('index') }}" class="btn btn-secondary">戻る</a>
    </div>
@endsection