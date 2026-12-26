@extends('layouts.app')

@section('title', '購入画面')

@section('content')

<h1 class="purchase-title">購入画面</h1>

@forelse($cart as $id => $item)

    <h3>商品名：{{ $item['product_name'] }}</h3>

    <h3>説明：{{ $item['description'] }}</h3>

    @if(!empty($item['img_path']))
        <img src="{{ asset('storage/' . $item['img_path']) }}" alt="{{ $item['product_name'] }}" class="img-fluid purchase-image">
    @endif

    <form id="sales-form-{{ $id }}" action="{{ route('sales.execute', $id) }}" method="POST">
        @csrf
        <div class="purchase-quantity">
            <input type="text" id="quantity-{{ $id }}" name="quantity" class="form-control purchase-quantity-input" pattern="[0-9]+" required>
        </div>

        <h3>金額：￥{{ $item['price'] }}</h3>
        <h3>残り：{{ $item['stock'] }}</h3>
        <h3>会社：{{ $item['company_name'] ?? '会社情報なし' }}</h3>
    </form>

    <div class="purchase-buttons">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#salesModal-{{ $id }}">
            購入する
        </button>

        <div class="modal fade" id="salesModal-{{ $id }}">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="salesModalLabel-{{ $id }}">購入確認</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <p>以下の商品を購入しますか？</p>
                        <p>商品名：{{ $item['product_name' ]}}</p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">キャンセル</button>
                        <button type="submit" class="btn btn-primary" form="sales-form-{{ $id }}">購入を確定</button>
                    </div>
                </div>
            </div>
        </div>

        <a href="{{ route('detail', $id) }}" class="btn btn-secondary">戻る</a>
    </div>


@empty
    <p>カートに商品がありません。</p>
@endforelse

@endsection