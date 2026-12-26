@extends('layouts.app')
@section('title', '出品商品詳細')
@section('content')

<h1 class="mypage-detail-title">出品商品詳細</h1>

<div class="mypage-detail-info">
    <h4>商品名：{{ $product->product_name }}</h4>
    <h4>説明：{{ $product->description }}</h4>
</div>

<div class="row align-items-center mypage-detail-image-area">
    <div class="col-md-2">
        <h4>画像：</h4>
    </div>

    <div class="col-md-10">
        <img src="{{ asset('storage/' . $product->img_path) }}"
             alt="{{ $product->product_name }}"
             class="img-fluid mypage-detail-image">
    </div>
</div>

<h4 class="mypage-detail-price">
    金額：￥{{ number_format($product->price) }}
</h4>

<div class="d-flex gap-3 mypage-detail-buttons">
    <a href="{{ route('mypage.edit', $product->id) }}" class="btn btn-primary">編集</a>

    <form action="{{ route('mypage.destroy', $product->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger"
                onclick="return confirm('本当に削除しますか？')">
            削除する
        </button>
    </form>

    <a href="{{ route('mypage') }}" class="btn btn-secondary">戻る</a>
</div>

@endsection