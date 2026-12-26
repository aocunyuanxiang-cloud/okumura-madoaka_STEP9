
@extends('layouts.app')
@section('title', 'mypage')
@section('content')

<h1 class="mypage-title">マイページ</h1>

<div class="row mypage-user-area">
    <div class="col-12 mypage-edit-area">
        <a href="{{ route('account.edit') }}" class="btn btn-primary">アカウント編集</a>
    </div>

    <div class="col-md-6">
        <p>ユーザ名：{{ $user->name }}</p>
        <p>Eメール：{{ $user->email }}</p>
    </div>

    <div class="col-md-6">
        <p>名前：{{ $user->name_kanji }}</p>
        <p>カナ：{{ $user->name_kana }}</p>
    </div>
</div>

<h4>＜出品商品＞</h4>

<div class="mypage-create-area">
    <a href="{{ route('create') }}" class="btn btn-primary">新規登録</a>
</div>

<table class="table mypage-product-table">
    <thead>
        <tr>
            <th>商品番号</th>
            <th>商品名</th>
            <th>商品説明</th>
            <th>料金（￥）</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->product_name }}</td>
                <td>{{ $product->description }}</td>
                <td>{{ $product->price }}</td>
                <td>
                    <a href="{{ route('mypage.detail', $product->id) }}" class="btn btn-success">詳細</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">出品商品はありません</td>
            </tr>
        @endforelse
    </tbody>
</table>

<h4 class="mypage-purchase-title">＜購入した商品＞</h4>

<table class="table mypage-purchase-table">
    <thead>
        <tr>
            <th>商品名</th>
            <th>商品説明</th>
            <th>料金（￥）</th>
            <th>個数</th>
        </tr>
    </thead>
    <tbody>
        @forelse($sales as $sale)
            <tr>
                <td>{{ $sale->product->product_name ?? '商品情報なし' }}</td>
                <td>{{ $sale->product->description ?? '' }}</td>
                <td>{{ $sale->product->price ?? '' }}</td>
                <td>{{ $sale->quantity }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">購入した商品はありません</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
