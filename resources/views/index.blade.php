@extends('layouts.app')
@section('title', '商品一覧')
@section('content')
<h1 class="product-list-title">商品一覧</h1>

<form action="{{ route('search') }}" method="GET" class="product-list-search" id="search-form">
    <div class="row align-items-center justify-content-center g-3">
        <div class="col-4">
            <input type="text" name="product_name" class="form-control" placeholder="商品名を入力" value="{{ request('product_name') }}">
        </div>

        <div class="col-3">
            <input type="text" name="min_price" class="form-control" placeholder="最低価格" value="{{ request('min_price') }}">
        </div>

        <div class="col-auto">
            ～
        </div>

        <div class="col-3">
            <input type="text" name="max_price" class="form-control" placeholder="最高価格" value="{{ request('max_price') }}">
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-primary">検索</button>
        </div>
    </div>
</form>

<p id="search-error"></p>

<table class="table align-middle product-list-table">
    <thead>
        <tr>
            <th>商品番号</th>
            <th>商品名</th>
            <th>商品説明</th>
            <th>画像</th>
            <th>料金(￥)</th>
            <th></th>
        </tr>
    </thead>

    <tbody id="product-list">
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->product_name }}</td>
            <td>{{ $product->description }}</td>
            <td>
                <img src="{{ asset('storage/' . $product->img_path) }}" width="70">
            </td>
            <td>{{ $product->price }}</td>
            <td>
                <a href="{{ route('detail', $product->id) }}" class="btn btn-success">詳細</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<script>
document.getElementById('search-form').addEventListener('submit', function(event) {
    event.preventDefault();

    const form = this;
    const params = new URLSearchParams(new FormData(form));

    fetch(form.action + '?' + params.toString(), {
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('検索に失敗しました。');
        }

        return response.json();
    })
    .then(products => {
        const productList = document.getElementById('product-list');
        const errorMessage = document.getElementById('search-error');

        productList.innerHTML = '';
        errorMessage.textContent = '';

        if (products.length === 0) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 6;
            cell.textContent = '該当する商品がありません。';

            row.appendChild(cell);
            productList.appendChild(row);

            return;
        }

        products.forEach(product => {
            const row = document.createElement('tr');

            const idCell = document.createElement('td');
            idCell.textContent = product.id;

            const nameCell = document.createElement('td');
            nameCell.textContent = product.product_name;

            const descriptionCell = document.createElement('td');
            descriptionCell.textContent = product.description;

            const imageCell = document.createElement('td');
            const image = document.createElement('img');
            image.src = product.img_url;
            image.width = 70;
            image.alt = product.product_name;
            imageCell.appendChild(image);

            const priceCell = document.createElement('td');
            priceCell.textContent = product.price;

            const detailCell = document.createElement('td');
            const detailLink = document.createElement('a');
            detailLink.href = product.detail_url;
            detailLink.className = 'btn btn-success';
            detailLink.textContent = '詳細';
            detailCell.appendChild(detailLink);

            row.appendChild(idCell);
            row.appendChild(nameCell);
            row.appendChild(descriptionCell);
            row.appendChild(imageCell);
            row.appendChild(priceCell);
            row.appendChild(detailCell);

            productList.appendChild(row);
        });
    })
    .catch(error => {
        document.getElementById('search-error').textContent = error.message;
    });
});
</script>
@endsection