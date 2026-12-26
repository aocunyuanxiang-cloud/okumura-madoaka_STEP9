@extends('layouts.app')
@section('title', '商品登録')
@section('content')

<h1 class="product-create-title">商品登録</h1>

<form action="{{ route('store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="product-create-form-group">
        <label for="product_name" class="form-label">商品名</label>
        <input type="text" id="product_name" name="product_name" class="form-control" value="{{ old('product_name') }}" required>
    </div>

    <div class="product-create-form-group">
        <label for="price" class="form-label">価格</label>
        <input type="text" id="price" name="price" class="form-control" value="{{ old('price') }}" required>
    </div>

    <div class="product-create-form-group">
        <label for="description" class="form-label">商品説明</label>
        <input type="text" id="description" name="description" class="form-control" value="{{ old('description') }}" required>
    </div>

    <div class="product-create-form-group">
        <label for="stock" class="form-label">在庫数</label>
        <input type="text" id="stock" name="stock" class="form-control" value="{{ old('stock') }}" required>
    </div>

    <div class="product-create-image-group">
        <label for="img_path" class="form-label">商品画像</label>
        <input type="file" id="img_path" name="img_path" class="form-control" accept="image/*" required>
    </div>

    <div class="product-create-buttons">
        <a href="{{ route('mypage') }}" class="btn btn-secondary">戻る</a>
        <button type="submit" class="btn btn-primary">登録</button>
    </div>
</form>

@endsection