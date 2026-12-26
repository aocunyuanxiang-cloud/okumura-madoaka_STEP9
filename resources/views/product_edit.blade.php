@extends('layouts.app')

@section('title', '出品商品編集')

@section('content')

<h1 class="product-edit-title">出品商品編集</h1>

<form action="{{ route('mypage.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="product-edit-form-group">
        <label for="product_name" class="form-label">商品名</label>
        <input type="text" id="product_name" name="product_name" class="form-control"
            value="{{ old('product_name', $product->product_name) }}" required>
    </div>

    <div class="product-edit-form-group">
        <label for="price" class="form-label">価格</label>
        <input type="text" id="price" name="price" class="form-control"
            value="{{ old('price', $product->price) }}" required>
    </div>

    <div class="product-edit-form-group">
        <label for="description" class="form-label">商品説明</label>
        <input type="text" id="description" name="description" class="form-control"
            value="{{ old('description', $product->description) }}" required>
    </div>

    <div class="product-edit-form-group">
        <label for="stock" class="form-label">在庫数</label>
        <input type="text" id="stock" name="stock" class="form-control"
            value="{{ old('stock', $product->stock) }}" required>
    </div>

    <div class="product-edit-image-group">
        <label for="img_path" class="form-label">商品画像</label>

        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('storage/' . $product->img_path) }}"
                alt="{{ $product->product_name }}"
                class="product-edit-image">
            <input type="file" id="img_path" name="img_path" class="form-control" accept="image/*">
        </div>
    </div>

    <div class="product-edit-buttons">
        <a href="{{ route('mypage.detail', $product->id) }}" class="btn btn-secondary">戻る</a>
        <button type="submit" class="btn btn-primary">更新</button>
    </div>
</form>

@endsection